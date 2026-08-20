<?php
namespace Model;

use Model\Connection;

use PDO;
use PDOException;

class Imc
{

    private $db;

    /**
     * TODA VEZ QUE EU PRECISAR CRIAR UM IMC
     * EU TENHO QUE MANTER A CONEXÃO COM O BANCO DE DADOS ATIVA
     * CONSTRUCT SIGNIFICA CONSTRUTOR -> O QUE O OBJETO IRÁ 
     * PRECISAR PARA CONTER OS DADOS QUE EU PRECISO?
     */

    public function __construct()
    {
        $this->db = Connection::getInstance();
    }
    /**
     * Registra um novo IMC.
     * @param float $weight Peso
     * @param float  $height Altura
     * @param float $result Resultado do cálculo de IMC
     * @param int  $id_user Usuário relacionado ao registro
     * @author analuisadev <ana.l.santos6@ba.docente.senai.br>
     * @return bool Registro bem sucedido
     * @throws PDOException erro ao criar IMC
     */
    public function createImc(float $weight, float $height, float $result, int $id_user): bool
    {
        try {
            $sql = "INSERT INTO imcs(weight, height, result, created_at, id_user) VALUES (:weight, :height, :result, NOW(), :id_user)";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":weight", $weight, PDO::PARAM_STR);
            $stmt->bindParam(":height", $height, PDO::PARAM_STR);
            $stmt->bindParam(":result", $result, PDO::PARAM_STR);
            $stmt->bindValue(":id_user", $id_user, PDO::PARAM_INT);

            return $stmt->execute();


        } catch (PDOException $error) {
            error_log("Erro ao criar IMC:" . $error->getMessage());
            return false;
        }
    }
    /**
     * Busca pelo histório dos últimos seis IMCs cadastrados.
     * @param int $id_user id do usuário
     * @author analuisadev <ana.l.santos6@ba.docente.senai.br>
     * @return array array de IMCs
     * @throws PDOException erro ao buscar IMCs
     */
    public function getImcHistory(int $id_user): array|bool
    {
        try {
            $sql = "SELECT * FROM imcs WHERE id_user = :id_user ORDER BY created_at ASC LIMIT 6";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id_user", $id_user, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC); 

        } catch (PDOException $error) {
            error_log("Erro ao buscar IMC: ");
            return false;
        }
    }
    /**
     * Exclusão de IMC.
     * @param int $id id do IMC a ser excluido
     * @author analuisadev <ana.l.santos6@ba.docente.senai.br>
     * @return bool Operação bem sucediade
     * @throws PDOException erro ao excluir IMC
     */
    public function deleteImc(int $id): bool
    {
        try {
            $sql = "DELETE from imcs WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $error) {
            error_log("Erro ao excluir IMC: " . $error->getMessage());
            return false;
        }
    }


}