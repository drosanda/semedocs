<?php
class Produk extends SENE_Controller{
  public function __construct(){
    parent::__construct();
  }
  ...
  public function review(){
    $id = $this->input->request('id'); // nilai yang dikirim melalui parameter URL / GET
    $review = $this->input->get('nama'); // nilai yang dikirim dari atribut name="review" melalui POST
    $rating = $this->input->get('gender'); // nilai yang dikirim dari atribut name="gender" melalui POST
    ...
  }
}
