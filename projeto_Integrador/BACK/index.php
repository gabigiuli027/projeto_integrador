<?php

header("Content-Type: application/json;charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

require "config.php";

$rota = $_GET["rota"] ?? "";
$metodo = $_SERVER["REQUEST_METHOD"];

$corpo = json_decode(file_get_contents("php://input"), true) ?? [];

function teste(){
    echo json_encode(["mensagem" => "Back-end respondendo com sucesso!"]);
    exit;
}

//CREATE PESSOA
function createPessoa($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO PESSOA (NOME, EMAIL, TELEFONE, CPF, DATA_NASCIMENTO, TIPO_PESSOA)
            VALUES (?,?,?,?,?,?)"
    );
    $stmt->execute([$dados["nome"], 
                    $dados["email"], 
                    $dados["telefone"], 
                    $dados["cpf"],
                    $dados["data_nascimento"],
                    $dados["tipo_pessoa"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Pessoa criada com sucesso!",
        "id" => $con->lastInsertId()]
    );
}
//READ PESSOA
function readPessoa($con){
    $stmt = $con->query("SELECT * FROM pessoa");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE PESSOA
function updatePessoa($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE PESSOA SET nome = ?, email = ?, telefone = ?, cpf = ?, data_nascimento = ?, tipo_pessoa = ?
        WHERE id_pessoa = ?"
    );
    $stmt -> execute([ $dados["nome"], 
                       $dados["email"], 
                       $dados["telefone"], 
                       $dados["cpf"],
                       $dados["data_nascimento"],
                       $dados["tipo_pessoa"],
                       $id]);
    echo json_encode(["mensagem" => "Pessoa alterada com sucesso!"]);
}
//DELETE PESSOA
function deletePessoa($con, $id){
    $stmt= $con->prepare("DELETE FROM Pessoa WHERE id_pessoa = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Pessoa removida com sucesso!"]);
}

//OUTROS CRUDS SÃO FEITOS JUNTO

//CREATE ALUNO (o id_pessoa vem da tabela pessoa)
function createAluno($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO ALUNO (ID_PESSOA, MATRICULA, ID_TURMA)
            VALUES (?,?,?)"
    );
    $stmt->execute([$dados["id_pessoa"], 
                    $dados["matricula"], 
                    $dados["id_turma"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Aluno criado com sucesso!"]
    );
}   
//READ ALUNO
function readAluno($con){
    $stmt = $con->query("SELECT * FROM Aluno");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE ALUNO
function updateAluno($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Aluno SET matricula = ?, id_turma = ?
        WHERE id_pessoa = ?"
    );
    $stmt -> execute([ $dados["matricula"], 
                       $dados["id_turma"], 
                       $id]);
    echo json_encode(["mensagem" => "Aluno alterado com sucesso!"]);
}
//DELETE ALUNO
function deleteAluno($con, $id){
    $stmt= $con->prepare("DELETE FROM Aluno WHERE id_pessoa = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Aluno removido com sucesso!"]);
}

//OUTRO

//CREATE FUNCIONARIO
function createFuncionario($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO FUNCIONARIO (ID_PESSOA, NIF)
            VALUES (?,?)"
    );
    $stmt->execute([$dados["id_pessoa"], 
                    $dados["nif"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Funcionário criado com sucesso!"]
    );
}
//READ FUNCIONARIO
function readFuncionario($con){
    $stmt = $con->query("SELECT * FROM Funcionario");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE FUNCIONARIO
function updateFuncionario($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Funcionario SET nif = ?
        WHERE id_pessoa = ?"
    );
    $stmt -> execute([ $dados["nif"], 
                       $id]);
    echo json_encode(["mensagem" => "Funcionário alterado com sucesso!"]);
}
//DELETE FUNCIONARIO
function deleteFuncionario($con, $id){
    $stmt= $con->prepare("DELETE FROM Funcionario WHERE id_pessoa = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Funcionário removido com sucesso!"]);
}

//OUTRO

//CREATE VISITANTE (só tem o id_pessoa, por isso não tem update)
function createVisitante($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO VISITANTE (ID_PESSOA)
            VALUES (?)"
    );
    $stmt->execute([$dados["id_pessoa"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Visitante criado com sucesso!"]
    );
}
//READ VISITANTE
function readVisitante($con){
    $stmt = $con->query("SELECT * FROM Visitante");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//DELETE VISITANTE
function deleteVisitante($con, $id){
    $stmt= $con->prepare("DELETE FROM Visitante WHERE id_pessoa = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Visitante removido com sucesso!"]);
}

//OUTRO

//CREATE CURSO
function createCurso($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO CURSO (NOME, DESCRICAO)
            VALUES (?,?)"
    );
    $stmt->execute([$dados["nome"], 
                    $dados["descricao"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Curso criado com sucesso!",
        "id" => $con->lastInsertId()]
    );
}
//READ CURSO
function readCurso($con){
    $stmt = $con->query("SELECT * FROM Curso");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE CURSO
function updateCurso($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Curso SET nome = ?, descricao = ?
        WHERE id_curso = ?"
    );
    $stmt -> execute([ $dados["nome"], 
                       $dados["descricao"], 
                       $id]);
    echo json_encode(["mensagem" => "Curso alterado com sucesso!"]);
}
//DELETE CURSO
function deleteCurso($con, $id){
    $stmt= $con->prepare("DELETE FROM Curso WHERE id_curso = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Curso removido com sucesso!"]);
}

//OUTRO

//CREATE TURMA
function createTurma($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO TURMA (NOME, HORARIO_INICIO, HORARIO_FIM, DATA_INICIO, DATA_FIM, ID_CURSO)
            VALUES (?,?,?,?,?,?)"
    );
    $stmt->execute([$dados["nome"], 
                    $dados["horario_inicio"], 
                    $dados["horario_fim"], 
                    $dados["data_inicio"],
                    $dados["data_fim"],
                    $dados["id_curso"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Turma criada com sucesso!",
        "id" => $con->lastInsertId()]
    );
}
//READ TURMA
function readTurma($con){
    $stmt = $con->query("SELECT * FROM Turma");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE TURMA
function updateTurma($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Turma SET nome = ?, horario_inicio = ?, horario_fim = ?, data_inicio = ?, data_fim = ?, id_curso = ?
        WHERE id_turma = ?"
    );
    $stmt -> execute([ $dados["nome"], 
                       $dados["horario_inicio"], 
                       $dados["horario_fim"], 
                       $dados["data_inicio"],
                       $dados["data_fim"],
                       $dados["id_curso"],
                       $id]);
    echo json_encode(["mensagem" => "Turma alterada com sucesso!"]);
}
//DELETE TURMA
function deleteTurma($con, $id){
    $stmt= $con->prepare("DELETE FROM Turma WHERE id_turma = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Turma removida com sucesso!"]);
}

//OUTRO

//CREATE ACESSO
function createAcesso($con, $dados){
    $stmt = $con ->prepare(
        "INSERT INTO ACESSO (ID_PESSOA, DATA_HORA, TIPO)
            VALUES (?,?,?)"
    );
    $stmt->execute([$dados["id_pessoa"], 
                    $dados["data_hora"], 
                    $dados["tipo"]]);
    http_response_code(201);
    echo json_encode(
        ["mensagem" => "Acesso registrado com sucesso!",
        "id" => $con->lastInsertId()]
    );
}
//READ ACESSO
function readAcesso($con){
    $stmt = $con->query("SELECT * FROM Acesso");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
//UPDATE ACESSO
function updateAcesso($con, $id, $dados){ 
    $stmt = $con ->prepare(
        "UPDATE Acesso SET id_pessoa = ?, data_hora = ?, tipo = ?
        WHERE id_acesso = ?"
    );
    $stmt -> execute([ $dados["id_pessoa"], 
                       $dados["data_hora"], 
                       $dados["tipo"], 
                       $id]);
    echo json_encode(["mensagem" => "Acesso alterado com sucesso!"]);
}
//DELETE ACESSO
function deleteAcesso($con, $id){
    $stmt= $con->prepare("DELETE FROM Acesso WHERE id_acesso = ?");
    $stmt->execute([$id]);
    echo json_encode(["mensagem" => "Acesso removido com sucesso!"]);
}


//ROTAS NOMEADAS
if ($rota === "pessoa") {
    switch($metodo){
        case "POST":
            createPessoa($con, $corpo);
            break;
        case "GET":
            readPessoa($con);
            break;
        case "PUT":
            updatePessoa($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deletePessoa($con, $_GET["id"]);
            break;
        default:
            teste();

    }

}else if ($rota === "aluno"){
   switch($metodo){
        case "POST":
            createAluno($con, $corpo);
            break;
        case "GET":
            readAluno($con);
            break;
        case "PUT":
            updateAluno($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteAluno($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}else if ($rota === "funcionario"){
   switch($metodo){
        case "POST":
            createFuncionario($con, $corpo);
            break;
        case "GET":
            readFuncionario($con);
            break;
        case "PUT":
            updateFuncionario($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteFuncionario($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}else if ($rota === "visitante"){
   switch($metodo){
        case "POST":
            createVisitante($con, $corpo);
            break;
        case "GET":
            readVisitante($con);
            break;
        case "DELETE":
            deleteVisitante($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}else if ($rota === "curso"){
   switch($metodo){
        case "POST":
            createCurso($con, $corpo);
            break;
        case "GET":
            readCurso($con);
            break;
        case "PUT":
            updateCurso($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteCurso($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}else if ($rota === "turma"){
   switch($metodo){
        case "POST":
            createTurma($con, $corpo);
            break;
        case "GET":
            readTurma($con);
            break;
        case "PUT":
            updateTurma($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteTurma($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}else if ($rota === "acesso"){
   switch($metodo){
        case "POST":
            createAcesso($con, $corpo);
            break;
        case "GET":
            readAcesso($con);
            break;
        case "PUT":
            updateAcesso($con, $_GET["id"], $corpo);
            break;
        case "DELETE":
            deleteAcesso($con, $_GET["id"]);
            break;
        default:
            teste();

    } 
}