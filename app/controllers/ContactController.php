<?php
class ContactController
{
    public function index(): void
    {
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/contact.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}
