<?php
class HomeController
{
    public function __construct(private PDO $pdo) {}

    public function index(): void
    {
        ['outfits' => $outfits, 'inventory' => $inventory] = $this->loadCatalog();
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/home.php';
        require __DIR__ . '/../views/outfits/index.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function outfits(): void
    {
        header('Location: index.php?route=home#outfit-catalog');
        exit;
    }

    private function loadCatalog(): array
    {
        $outfits = $this->pdo->query('SELECT * FROM outfits ORDER BY outfit_id DESC')->fetchAll();
        $inventory = $this->pdo->query(
            'SELECT COUNT(CASE WHEN available = 1 THEN 1 END) AS in_stock,
                    COUNT(CASE WHEN available = 0 THEN 1 END) AS rented
             FROM outfits'
        )->fetch();

        return ['outfits' => $outfits, 'inventory' => $inventory];
    }

    public function dashboard(): void
    {
        require_login();
        $isAdmin = current_user()['role'] === 'admin';

        if ($isAdmin) {
            $stats = [
                'outfits' => (int) $this->pdo->query('SELECT COUNT(*) FROM outfits')->fetchColumn(),
                'in_stock' => (int) $this->pdo->query('SELECT COUNT(*) FROM outfits WHERE available = 1')->fetchColumn(),
                'rentals' => (int) $this->pdo->query('SELECT COUNT(*) FROM rentals')->fetchColumn(),
                'pending' => (int) $this->pdo->query("SELECT COUNT(*) FROM rentals WHERE status = 'pending'")->fetchColumn(),
                'payments' => (float) $this->pdo->query('SELECT COALESCE(SUM(amount),0) FROM payments')->fetchColumn(),
            ];
            $recent = $this->pdo->query(
                'SELECT r.rental_id,r.start_date,r.end_date,r.total,r.status,o.name outfit_name,u.username
                 FROM rentals r
                 JOIN outfits o ON o.outfit_id=r.outfit_id
                 JOIN users u ON u.user_id=r.user_id
                 ORDER BY r.rental_id DESC LIMIT 5'
            )->fetchAll();
        } else {
            $userId = current_user()['user_id'];
            $statsStmt = $this->pdo->prepare(
                "SELECT COUNT(*) AS rentals,
                        COUNT(CASE WHEN status IN ('pending','approved') THEN 1 END) AS active
                 FROM rentals WHERE user_id=?"
            );
            $statsStmt->execute([$userId]);
            $customerStats = $statsStmt->fetch();
            $stats = [
                'rentals' => (int) $customerStats['rentals'],
                'active' => (int) $customerStats['active'],
            ];
            $recentStmt = $this->pdo->prepare(
                'SELECT r.rental_id,r.start_date,r.end_date,r.total,r.status,o.name outfit_name
                 FROM rentals r JOIN outfits o ON o.outfit_id=r.outfit_id
                 WHERE r.user_id=? ORDER BY r.rental_id DESC LIMIT 5'
            );
            $recentStmt->execute([$userId]);
            $recent = $recentStmt->fetchAll();
        }

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/dashboard/index.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}
