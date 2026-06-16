<?php   
    namespace Projeto\ti23t\php;

class Funcao{
    //Encapsulament = EVITAR que outro classes do projeto acsse, direta,emte as suas varoáveis
    private int $num1;
    private int $num2;
    private int $resultado;

    //Construtor = Instancia as variáveis = Dar Valores Iniciais
    public function __construct(){
        $this->resultado = 0;
    }// fim do constructor

    //Construtor = Instancia as varáveis = Dar Valores Iniciais
    public function coletar(int $num1, int $num2){
        $this->num1 = $num1;
        $this->num2 = $num2;
    }//fim do coletar

    //Métdods modificadores(SET e acesso(GET)

    public function __get(string $dados):mixed
    {
        return $this->dados;
    }//fim do get

    public function __set(string $variavel, string $novoDado):void
    {
        $this->varavel =$novoDado;
    }//fim do set

    //Métodos - somar, subitrair, multiplicar, dividir
    public function somar(){
        //Usando a função SET
        $this->resultado = $this->num1 + $this->num2;
    }//fim do método somar

    public function subtrair(){
        $this->resultado = $this->num1 - $this->num2; 
    }//fim do método subtrair

    public function multiplicar(){
        $thid->resultado = $this->num1 * $this->num2;
    }//fim do multiplicar

    public function dividir(){
        if($thid->num2 <= 0){
            $this->resultado = "Impossível dividir por zero!";
        }else{
            $this->resultado = $this->num1 / $this->num2;
        }
    }//fim do dividir
}//fim da classe funçãp
?><!-- Fechamento da TAG PHP -->    