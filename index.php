<?php

class continent {
   public $nameContinent;
   
   public function __construct($continent){
      $this->nameContinent = $continent;
   }
}


class country extends continent {
   public $nameCountry;

   public function __construct($continent, $country){

   parent::__construct($continent);
   $this->nameCountry = $country;
   }

}


class region extends country {
   public $nameRegion;

   public function __construct($continent, $country, $region){

   parent::__construct($continent, $country);
   $this->nameRegion = $region;
   }
}


class province extends region {
   public $nameProvince;

   public function __construct($continent, $country, $region, $province){
      
   parent::__construct($continent, $country, $region);
   $this->nameProvince = $province;
   }
}


class city extends province {
   public $nameCity;

   public function __construct($continent, $country, $region, $province, $city){

   parent::__construct($continent, $country, $region, $province);
   $this->nameCity = $city;
   }
}


class street extends city {
   public $nameStreet;

   public function __construct($continent, $country, $region, $province, $city, $street){  

   parent::__construct($continent, $country, $region, $province, $city);
   $this->nameStreet = $street;
}


public function getMyCurrentLocation(){

   return "Mi trovo in {$this->nameContinent},{$this->nameCountry},{$this->nameRegion},{$this->nameProvince},{$this->nameCity},{$this->nameStreet}";
}

}

$myLocation = new Street ("Europa", "Italia", "Puglia", "Ba", "Bari", "Strada San Giorgio Martire 2D");

var_dump($myLocation->getMyCurrentLocation());


