<?php
class ApiController
{
    public function __construct(private PDO $pdo) {}
    public function outfits(): void
    {
        header('Content-Type: application/json');
        $q=trim($_GET['q']??'');
        if(strlen($q)>100){http_response_code(400);echo json_encode(['error'=>'Search term too long']);return;}
        $stmt=$this->pdo->prepare('SELECT outfit_id,name,size,color,rental_price,available,image_url FROM outfits WHERE name LIKE ? OR color LIKE ? OR size LIKE ? ORDER BY name LIMIT 20');
        $term='%'.$q.'%';$stmt->execute([$term,$term,$term]);$outfits=$stmt->fetchAll();
        foreach($outfits as &$outfit){$outfit['rental_price_rwf']=(int)round((float)$outfit['rental_price']*USD_TO_RWF_RATE);}
        unset($outfit);
        echo json_encode($outfits,JSON_UNESCAPED_SLASHES);
    }
}
