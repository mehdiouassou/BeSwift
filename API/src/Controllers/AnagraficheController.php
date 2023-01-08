<?php

class AnagraficheController
{
    private $gateway;
    public function __construct(AnagraficheGateway $gateway)
    {
        $this->gateway = $gateway;
    }
    public function processRequest(string $method, ?string $id) : void 
    {
        if($id) {

            $this->processSingularRequest($method, $id);
        }
        else {

            $this->processMultipleRequest($method);
        }
    }

    private function processSingularRequest(string $method, ?string $id) : void
    {
        switch ($method) {
            case "GET":
                echo json_encode($this->gateway->get($id));
                break;
            case "PUT":
                $data = (array) json_decode(file_get_contents("php://input"), true);
                
                $errors = $this->getValidationErrors($data);
                
                if ( ! empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["Errori" => $errors]);
                    break;
                }
                
                $this->gateway->update($this->gateway->get($id), ($data));
                
                http_response_code(200);
                echo json_encode([
                    "message" => "Dati anagrafici aggiornati",
                    "id" => $id
                ]);
                break;
                
            case "DELETE":
                $this->gateway->delete($id);
                
                http_response_code(200);
                echo json_encode([
                    "message" => "Dati anagrafici eliminati",
                    "id" => $id
                ]);
                break;

            default:
                http_response_code(405);
                header("Allow: GET, PUT, DELETE");
        }
    }
    private function processMultipleRequest(string $method) : void
    {
        switch ($method) {
            case "GET":
                echo json_encode($this->gateway->getAll());
                break;
                
            case "POST":
                $data = (array) json_decode(file_get_contents("php://input"), true);
                
                $errors = $this->getValidationErrors($data);
                
                if ( ! empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["Errori" => $errors]);
                    break;
                }
                
                $id = $this->gateway->create($data);
                
                http_response_code(201);
                echo json_encode([
                    "message" => "Dati anagrafici creati",
                    "id" => $id
                ]);
                break;
            
            default:
                http_response_code(405);
                header("Allow: GET, POST");
        }
    }

    private function getValidationErrors(array $data, bool $is_new = true): array
    {
        $errors = [];
        
        if (array_key_exists("ID", $data)) {
            if (filter_var($data["size"], FILTER_VALIDATE_INT) === false) {
                $errors[] = "il campo ID deve essere un numero intero";
            }
        }
        
        return $errors;
    }

}