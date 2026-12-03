<?php

namespace App\Classes;

class Tarifas {
    public static function lista() {
        return [
            "S" => ["talla" => "S", "precio" => 8.00],
            "M" => ["talla" => "M", "precio" => 8.00],
            "L" => ["talla" => "L", "precio" => 9.00],
            "XL" => ["talla" => "XL", "precio" => 10.00]
        ];
    }
}
