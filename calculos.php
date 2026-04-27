<?php

class calculos{
    public static function sumar($n1,$n2){
        $suma=$n1+$n2;
        return $suma;
    }

    public static function restar($n1,$n2){
        $resta=$n1-$n2;
        return $resta;
    }

    public static function mult($n1,$n2){
        $mult=$n1*$n2;
        return $mult;
    }

    public static function div($n1,$n2){
        $div=$n1/$n2;
        return $div;
    }
}

?>