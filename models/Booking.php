<?php

class Booking {

    private $db;

    public function __construct()
    {
        $this->db = new PDO(
            "mysql:host=localhost;dbname=flight_booking",
            "root",
            ""
        );
    }

    public function create($data)
    {
        $sql = "INSERT INTO bookings 
                (full_name, email, origin, destination, departure, passengers)
                VALUES 
                (:full_name, :email, :origin, :destination, :departure, :passengers)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
    }
}