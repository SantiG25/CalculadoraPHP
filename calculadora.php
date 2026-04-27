<html>
<head>
    <title>Calculadora</title>
</head>
<body>
    <?php
    include('calculos.php');
    
    if(isset($_REQUEST['calcular'])){
    $n1=$_REQUEST['n1'];
    $n2=$_REQUEST['n2'];
    $op=$_REQUEST['opciones'];
    
    
        switch($op){
            case 0: echo "El resultado de la suma es: ".calculos::sumar($n1,$n2);break;
            case 1: echo "El resultado de la resta es: ".calculos::restar($n1,$n2);break;
            case 2: echo "El resultado de la division es: ".calculos::div($n1,$n2);break;
            case 3: echo "El resultado de la multiplicacion es: ".calculos::mult($n1,$n2);break;
            
    
        }
    }
    ?>
</body>
</html>