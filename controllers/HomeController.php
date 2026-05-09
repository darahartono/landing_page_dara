<?php

class HomeController extends Controller {
    public function index() {
        $flight = $this->model("Flight");

        $data["flights"] = $flight->getDestinations();

        $this->view("home", $data);
    }
}