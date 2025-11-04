<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/view.php';
require_once __DIR__ . '/../lib/url.php';

class HomeController
{
  public function index()
  {
    render('home');
  }
}
