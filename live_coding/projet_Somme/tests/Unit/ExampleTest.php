<?php
namespace Tests\Unit;
use Tests\TestCase;
use App\Services\CalculatriceService;


class test_calcul extends TestCase{
    public function test_calcul_somme(){
        $service=new CalculatriceService();
        $resultat=$service->calculer(5,3);
        $this->assertEquals(8,$resultat);
    }
}

