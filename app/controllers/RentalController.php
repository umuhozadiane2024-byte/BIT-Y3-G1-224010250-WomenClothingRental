<?php
class RentalController
{
    public function __construct(private PDO $pdo) {}

    public function index(): void
    {
        require_login();
        $sql = 'SELECT r.*, o.name outfit_name, o.size outfit_size, o.color outfit_color,
                       o.rental_price daily_rate, u.username, u.email
                FROM rentals r JOIN outfits o ON o.outfit_id=r.outfit_id
                JOIN users u ON u.user_id=r.user_id';
        if (current_user()['role'] !== 'admin') {
            $sql .= ' WHERE r.user_id=?';
            $stmt = $this->pdo->prepare($sql . ' ORDER BY r.rental_id DESC');
            $stmt->execute([current_user()['user_id']]);
        } else {
            $stmt = $this->pdo->query($sql . ' ORDER BY r.rental_id DESC');
        }
        $rentals = $stmt->fetchAll();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/rentals/index.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function create(): void
    {
        require_login();
        $errors=[];
        $outfits=$this->pdo->query("SELECT * FROM outfits WHERE available=1 ORDER BY name")->fetchAll();
        $selectedOutfitId=filter_var($_GET['outfit_id']??0,FILTER_VALIDATE_INT) ?: 0;
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            if (!verify_csrf()) $errors[]='Invalid security token.';
            $outfitId=filter_var($_POST['outfit_id']??0,FILTER_VALIDATE_INT);
            $start=$_POST['start_date']??'';$end=$_POST['end_date']??'';
            if (!$outfitId || !preg_match('/^\d{4}-\d{2}-\d{2}$/',$start) || !preg_match('/^\d{4}-\d{2}-\d{2}$/',$end) || $end<$start) $errors[]='Choose an outfit and valid date range.';
            if(!$errors){
                $overlap=$this->pdo->prepare("SELECT rental_id FROM rentals WHERE outfit_id=? AND status NOT IN ('cancelled','returned') AND start_date<=? AND end_date>=?");
                $overlap->execute([$outfitId,$end,$start]);
                if($overlap->fetch())$errors[]='The outfit is already reserved for that date range.';
            }
            $priceStmt=$this->pdo->prepare('SELECT rental_price FROM outfits WHERE outfit_id=? AND available=1');
            $priceStmt->execute([$outfitId]);$price=$priceStmt->fetchColumn();
            if ($price===false) $errors[]='Outfit is unavailable.';
            if (!$errors) {
                $days=(strtotime($end)-strtotime($start))/86400+1;
                $total=round((float)$price*$days,2);
                $stmt=$this->pdo->prepare('INSERT INTO rentals (outfit_id,user_id,start_date,end_date,total,status) VALUES (?,?,?,?,?,\'pending\')');
                $stmt->execute([$outfitId,current_user()['user_id'],$start,$end,$total]);
                $this->pdo->prepare('UPDATE outfits SET available=0 WHERE outfit_id=?')->execute([$outfitId]);
                flash('success','Rental request created.');
                redirect('rentals');
            }
        }
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/rentals/form.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function edit(): void
    {
        require_login();
        $id=filter_var($_GET['id']??0,FILTER_VALIDATE_INT);
        $stmt=$this->pdo->prepare('SELECT * FROM rentals WHERE rental_id=?');
        $stmt->execute([$id]);$rental=$stmt->fetch();
        if (!$rental || (current_user()['role']!=='admin' && $rental['user_id']!==current_user()['user_id'])) redirect('rentals');
        $outfits=$this->pdo->query('SELECT * FROM outfits ORDER BY name')->fetchAll();
        $errors=[];
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            if (!verify_csrf()) $errors[]='Invalid security token.';
            $start=$_POST['start_date']??'';$end=$_POST['end_date']??'';$status=$_POST['status']??$rental['status'];
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$start) || !preg_match('/^\d{4}-\d{2}-\d{2}$/',$end) || $end<$start) $errors[]='Valid date range required.';
            if (current_user()['role']!=='admin') $status=$rental['status'];
            if (!in_array($status,['pending','approved','returned','cancelled'],true)) $errors[]='Invalid status.';
            if(!$errors){
                $overlap=$this->pdo->prepare("SELECT rental_id FROM rentals WHERE rental_id<>? AND outfit_id=? AND status NOT IN ('cancelled','returned') AND start_date<=? AND end_date>=?");
                $overlap->execute([$id,$rental['outfit_id'],$end,$start]);
                if($overlap->fetch())$errors[]='The outfit is already reserved for that date range.';
            }
            if (!$errors) {
                $priceStmt=$this->pdo->prepare('SELECT rental_price FROM outfits WHERE outfit_id=?');
                $priceStmt->execute([$rental['outfit_id']]);
                $price=(float)$priceStmt->fetchColumn();
                $days=(strtotime($end)-strtotime($start))/86400+1;
                $total=round($price*$days,2);
                $this->pdo->beginTransaction();
                $update=$this->pdo->prepare('UPDATE rentals SET start_date=?,end_date=?,total=?,status=? WHERE rental_id=?');
                $update->execute([$start,$end,$total,$status,$id]);
                if(in_array($status,['returned','cancelled'],true)){
                    $this->pdo->prepare('UPDATE outfits SET available=1 WHERE outfit_id=?')->execute([$rental['outfit_id']]);
                }elseif($status==='approved'){
                    $this->pdo->prepare('UPDATE outfits SET available=0 WHERE outfit_id=?')->execute([$rental['outfit_id']]);
                }
                $this->pdo->commit();
                flash('success','Rental updated.');
                redirect('rentals');
            }
        }
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/rentals/form.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function delete(): void
    {
        require_login();
        if ($_SERVER['REQUEST_METHOD']!=='POST'||!verify_csrf()) redirect('rentals');
        $id=filter_var($_POST['id']??0,FILTER_VALIDATE_INT);
        $stmt=$this->pdo->prepare('SELECT * FROM rentals WHERE rental_id=?');
        $stmt->execute([$id]);$rental=$stmt->fetch();
        if ($rental && (current_user()['role']==='admin'||$rental['user_id']==current_user()['user_id'])) {
            try {
                $this->pdo->prepare('DELETE FROM rentals WHERE rental_id=?')->execute([$id]);
                $this->pdo->prepare('UPDATE outfits SET available=1 WHERE outfit_id=?')->execute([$rental['outfit_id']]);
                flash('success','Rental deleted.');
            } catch (PDOException $e) { flash('error','Rental has linked payments and cannot be deleted.'); }
        }
        redirect('rentals');
    }
}
