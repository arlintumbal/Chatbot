<?php
class HomeController extends Controller {
    public function index() {
        $this->rawView('home/index', ['title' => 'Login RS Advent']);
    }
}
