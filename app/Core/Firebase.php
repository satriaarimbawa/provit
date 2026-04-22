<?php

class Firebase {
    private $url;
    private $secret;

    public function __construct() {
        // Mengambil nilai dari file config/firebase.php
        $this->url = "https://provit-database-default-rtdb.firebaseio.com/";
        $this->secret = "vhCXXGe5EMPVikrhgRytKeUnWB7b4xde4sbjOBQR";
    }

    public function insert($path, $data) {
        $json = json_encode($data);
        $ch = curl_init($this->url . $path . ".json?auth=" . $this->secret);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }

    public function get($path) {
        $ch = curl_init($this->url . $path . ".json?auth=" . $this->secret);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }

    public function update($path, $data) {
        $json = json_encode($data);
        $ch = curl_init($this->url . $path . ".json?auth=" . $this->secret);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }

    public function delete($path) {
        $ch = curl_init($this->url . $path . ".json?auth=" . $this->secret);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }
}
