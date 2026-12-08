<?php
class PaymentController
{
    public function __construct(private PDO $pdo) {}
    public function index(): void
    {
        require_admin();
        $payments = $this->pdo->query(
            'SELECT p.payment_id,p.amount,p.method,p.paid_at,
                    r.rental_id,r.start_date,r.end_date,r.total rental_total,r.status rental_status,
                    o.name outfit_name,o.size outfit_size,o.color outfit_color,
                    u.username,u.email,
                    (SELECT COALESCE(SUM(paid.amount),0) FROM payments paid WHERE paid.rental_id=r.rental_id) total_paid
             FROM rentals r
             JOIN outfits o ON o.outfit_id=r.outfit_id
             JOIN users u ON u.user_id=r.user_id
             LEFT JOIN payments p ON p.rental_id=r.rental_id
             ORDER BY r.rental_id DESC,p.payment_id DESC'
        )->fetchAll();
        $collection = $this->pdo->query(
            'SELECT COALESCE(SUM(amount),0) total_collected,COUNT(*) transaction_count FROM payments'
        )->fetch();
        $rentalSummary = $this->pdo->query(
            'SELECT COUNT(*) total_rentals,
                    COALESCE(SUM(CASE WHEN COALESCE(payment_totals.total_paid,0)>=r.total THEN 1 ELSE 0 END),0) paid_rentals,
                    COALESCE(SUM(GREATEST(r.total-COALESCE(payment_totals.total_paid,0),0)),0) outstanding
             FROM rentals r
             LEFT JOIN (
                 SELECT rental_id,SUM(amount) total_paid
                 FROM payments
                 GROUP BY rental_id
             ) payment_totals ON payment_totals.rental_id=r.rental_id'
        )->fetch();
        $summary = [
            'collected' => (float) $collection['total_collected'],
            'transactions' => (int) $collection['transaction_count'],
            'rentals' => (int) $rentalSummary['total_rentals'],
            'paid_rentals' => (int) $rentalSummary['paid_rentals'],
            'outstanding' => (float) $rentalSummary['outstanding'],
        ];
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/payments/index.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
    public function create(): void
    {
        require_login();$errors=[];
        if(current_user()['role']==='admin'){
            $rentals=$this->pdo->query('SELECT r.rental_id,r.total,u.username FROM rentals r JOIN users u ON u.user_id=r.user_id ORDER BY r.rental_id DESC')->fetchAll();
        }else{
            $stmt=$this->pdo->prepare('SELECT r.rental_id,r.total,u.username FROM rentals r JOIN users u ON u.user_id=r.user_id WHERE r.user_id=? ORDER BY r.rental_id DESC');
            $stmt->execute([current_user()['user_id']]);
            $rentals=$stmt->fetchAll();
        }
        if($_SERVER['REQUEST_METHOD']==='POST'){
            if(!verify_csrf())$errors[]='Invalid security token.';
            $rentalId=filter_var($_POST['rental_id']??0,FILTER_VALIDATE_INT);$amount=filter_var($_POST['amount']??'',FILTER_VALIDATE_FLOAT);$method=$_POST['method']??'';
            if(!$rentalId||$amount===false||$amount<0||!in_array($method,['cash','mobile_money','card','bank'],true))$errors[]='Valid payment details required.';
            if(!$errors){
                $ownership=$this->pdo->prepare('SELECT user_id FROM rentals WHERE rental_id=?');
                $ownership->execute([$rentalId]);
                $owner=$ownership->fetchColumn();
                if($owner===false||(current_user()['role']!=='admin'&&(int)$owner!==current_user()['user_id']))$errors[]='You cannot pay for this rental.';
            }
            if(!$errors){$this->pdo->prepare('INSERT INTO payments (rental_id,amount,method,paid_at) VALUES (?,?,?,NOW())')->execute([$rentalId,$amount,$method]);flash('success','Payment recorded.');redirect('payments');}
        }
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/payments/form.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
    public function edit(): void
    {
        require_admin();$id=filter_var($_GET['id']??0,FILTER_VALIDATE_INT);$stmt=$this->pdo->prepare('SELECT * FROM payments WHERE payment_id=?');$stmt->execute([$id]);$payment=$stmt->fetch();if(!$payment)redirect('payments');$errors=[];$rentals=$this->pdo->query('SELECT rental_id,total FROM rentals ORDER BY rental_id DESC')->fetchAll();
        if($_SERVER['REQUEST_METHOD']==='POST'){if(!verify_csrf())$errors[]='Invalid security token.';$rentalId=filter_var($_POST['rental_id']??0,FILTER_VALIDATE_INT);$amount=filter_var($_POST['amount']??'',FILTER_VALIDATE_FLOAT);$method=$_POST['method']??'';if(!$rentalId||$amount===false||$amount<0||!in_array($method,['cash','mobile_money','card','bank'],true))$errors[]='Valid payment details required.';if(!$errors){$this->pdo->prepare('UPDATE payments SET rental_id=?,amount=?,method=? WHERE payment_id=?')->execute([$rentalId,$amount,$method,$id]);flash('success','Payment updated.');redirect('payments');}}
        require __DIR__ . '/../views/layout/header.php';require __DIR__ . '/../views/payments/form.php';require __DIR__ . '/../views/layout/footer.php';
    }
    public function delete(): void
    {
        require_admin();if($_SERVER['REQUEST_METHOD']!=='POST'||!verify_csrf())redirect('payments');$id=filter_var($_POST['id']??0,FILTER_VALIDATE_INT);$this->pdo->prepare('DELETE FROM payments WHERE payment_id=?')->execute([$id]);flash('success','Payment deleted.');redirect('payments');
    }
}
