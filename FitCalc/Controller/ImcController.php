<?php
namespace Controller;
use Model\Imc;

class ImcController{
    private $imcModel;

    public function __construct(){
        $this->imcModel = new Imc();
    }

    /**
     * VALIDAÇÃO DE NÚMEROS NEGATIVOS
     * @param float $wheight peso
     * @param float $height altura
     * @return array {BMIrange: string , imc: null|null} retorno final caso número seja negativo 
     */

    private function verifynegativeNumbers(float $wheight, float $height): array|null {
        if($wheight < 0 or $height < 0){
            return [
                "imc" => null,
                "BMIrange" => "O peso e a altura devem conter valores positivos."
            ];
        }

        return null;
    }

    /**
     * VALIDAÇÃO DE NÚMERO ZERO
     * @param float $wheight peso
     * @param float $height altura
     * @return array {BMIrange: string , imc: null|null} retorno final caso número seja zero 
     */

    private function verifyZeroNumbers(float $wheight, float $height): array|null{
        if($wheight == 0 or $height == 0){
            return [
                "imc" => null,
                "BMIrange" => "O peso e a altura devem ser maiores que zero."
            ];
        }
    }

    /**
     * VALIDAÇÃO DE DADOS PARA CALCULO DE IMC
     * @param float $wheight peso
     * @param float $height altura
     * @return array {BMIrange: string , imc: null|null} resultado da validação 
     */

    public function validateData(float $wheight, float $height){
        $negativeNumbers = $this->verifynegativeNumbers($wheight, $height);

        if($negativeNumbers !== null){
            return $negativeNumbers;
        }

        $ZeroNumbers = $this->verifyZeroNumbers($wheight, $height);

        if($ZeroNumbers !== null){
            return $ZeroNumbers;
        }

        return null;

    }

    /**
     * VALIDAÇÃO, CALCULO E CLASSIFICAÇÃO DE IMC
     * @param float $wheight peso
     * @param float $height altura
     * @return array {BMIrange: string , imc: float} IMC calculado e classificação
     */

    public function calculateImc(float $wheight, float $height){
        $this->validateData($wheight, $height);

        $imc = round($wheight / ($height * $height), 2);

        return [
            "imc" => $imc,
            "BMIrange" => $this->classifyIMC($imc)
        ];
    }

    /**
     * CLASSIFICAR IMC
     * @param float $imc Resultado da operação de cálculo de IMC
     * @return string Classificação IMC 
     */


    public function classifyIMC(float $imc): string {
        return match(true){
            $imc < 18.5 => "Abaixo do peso",
            $imc >= 18.5 and $imc < 25 => "Peso Normal",
            $imc >= 25 and $imc < 30 => "Sobrepeso",
            $imc >= 30 and $imc < 35 => "Obesidade grau I",
            $imc >= 35 and $imc < 40 => "Obesidade grau II",

            default => "Obesidade grau III"
        };
    }

    /**
     *  SALVAR IMC NO BANCO DE DADOS
     * @param float $weight peso
     * @param float $height altura
     * @param float $result resultado do cálculo de IMC
     * @param int $id_user indetificador do usuário 
     * @return bool cadastro bem sucedido  
     */

    public function saveIMC (float $wheight, float $height, float $result, int $id_user): bool {
        return $this->imcModel->createdImc($wheight, $height, $result, $id_user);
    }

    /**
     * EXCLUIR IMC
     * @param int $id indentificaum registro de IMC
     * @return bool retorno da exclusão (true/false)  
     */

    public function deleteIMC(int $id): bool {
        return $this->imcModel->deleteIMC($id); 
    }

    /**
     * BUSCA O HISTÓRICO DE IMC's CADASTRADOS PELO USUÁRIO
     * @param int $id_user identificador de usuário
     * @return array{imcHistory: array, menssage: string|array{imcHistory: array|bool, previousImc: mixed, recentImc: mixed, variation: float}} resultadop do IMC mais recente, IMC anterior ao recente e variação
     */

    public function getImcHistory(int $id_user): array{
        $imcHistory = $this->imcModel->getImcHistory($id_user);

        if (\count($imcHistory) < 2) {
            return [
                "menssage" => "Não há IMC's o suficiente para calcular a variação.",
                "imcHistory" => []
            ];
        }

        $recentImcKey = array_key_last($imcHistory);
       
        $previousImcKey = $imcHistory - 1;

        $recentImc = $imcHistory[$recentImcKey];
        $previousImc = $imcHistory[$previousImcKey];

        /*Ele irá fazer: 33.5 - 22.5 (esses números vem do resultado do
            cálculo do IMC)
            $variaton = 11;
        */
        $variation = round($recentImc["result"] - $previousImc["result"], 2);

        return [
            "recentImc" => $imcHistory["result"],
            "previousImc" => $previousImc["result"],
            "variation" => $variation,
            "imcHistory" => $imcHistory,
        ];
    }
}
// aaa