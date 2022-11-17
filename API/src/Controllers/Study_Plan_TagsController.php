<?php

class Study_Plan_TagsController implements Controller
{
    private $gateway;
    public function __construct(Study_Plan_TagsGateway $gateway)
    {
        $this->gateway = $gateway;
    }
    public function processRequest(string $method, ?string $study_planID, ?string $content) : void //? = tipo annullabile
    {
        if($study_planID && $content) {

            $this->processSingularRequestWithContent($method, $study_planID, $content);
        }
        else if ($study_planID) {
            
            $this->processSingularRequest($method, $study_planID);
        }
        else {

            $this->processMultipleRequest($method);
        }
    }

    public function processSingularRequest(string $method, ?string $id) : void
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
                    "message" => "Study plan aggiornato",
                    "id" => $id
                ]);
                break;
            case "DELETE":
                $this->gateway->delete($id);
                
                http_response_code(200);
                echo json_encode([
                    "message" => "Study plan eliminato",
                    "id" => $id
                ]);
                break;

            default:
                http_response_code(405);
                header("Allow: GET, PUT, DELETE");
        }
    }

    public function processSingularRequestWithContent(string $method, ?string $id, ?string $content) : void //php non ammette overloading.
    {
        switch ($method) {
            case "GET":
                echo json_encode($this->gateway->getWithContent($id, $content));
                break;
            case "PUT":
                $data = (array) json_decode(file_get_contents("php://input"), true);
                
                $errors = $this->getValidationErrors($data);
                
                if ( ! empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["Errori" => $errors]);
                    break;
                }
                
                $this->gateway->update($this->gateway->getWithContent($id, $content), ($data));
                
                http_response_code(200);
                echo json_encode([
                    "message" => "Study plan tag aggiornato",
                    "id" => $id
                ]);
                break;
            case "DELETE":
                $this->gateway->deleteWithContent($id, $content);
                
                http_response_code(200);
                echo json_encode([
                    "message" => "Study plan tag eliminato",
                    "id" => $id
                ]);
                break;

            default:
                http_response_code(405);
                header("Allow: GET, PUT, DELETE");
        }
    }

    public function processMultipleRequest(string $method) : void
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
                    "message" => "Study plan tag creato",
                    "id" => $id
                ]);
                break;
            default:
                http_response_code(405);
                header("Allow: GET, POST");
        }
    }

    public function getValidationErrors(array $data, bool $is_new = true): array
    {
        $errors = [];
        
        if ($is_new && empty($data["content"])) {
            $errors[] = "manca il campo content";
        }
        
        if (array_key_exists("ID", $data)) {
            if (filter_var($data["size"], FILTER_VALIDATE_INT) === false) {
                $errors[] = "il campo ID deve essere un intero";
            }
        }
        
        return $errors;
    }

}