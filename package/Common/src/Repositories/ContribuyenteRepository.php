<?php

namespace App\Common\Repositories;

use Mauloasan\BobConstruye\DynamoDB\DynamoDbClientFactory;
use Mauloasan\BobConstruye\DynamoDB\Entities\CajaRegistradora\ContribuyenteEntity;
use Aws\DynamoDb\DynamoDbClient;
use Aws\DynamoDb\Marshaler;

/**
 * Solo lectura acá — la tabla de contribuyente es propiedad de caja-registradora/backend,
 * este servicio (backend-2) solo necesita leer la razón social legal para los documentos
 * que emite (guías de remisión, liquidaciones de compra).
 */
class ContribuyenteRepository
{
    private DynamoDbClient $dbClient;
    private Marshaler $marshaler;
    private string $tableName;

    public function __construct()
    {
        $this->dbClient  = DynamoDbClientFactory::create();
        $this->marshaler = new Marshaler();
        $this->tableName = $_ENV['DYNAMODB_TABLE_CONTRIBUYENTES'];
    }

    public function get(string $profileId): ?ContribuyenteEntity
    {
        $result = $this->dbClient->getItem([
            'TableName' => $this->tableName,
            'Key'       => $this->marshaler->marshalItem(['profile_id' => $profileId]),
        ]);

        if (empty($result['Item'])) {
            return null;
        }

        return ContribuyenteEntity::fromArray($this->marshaler->unmarshalItem($result['Item']));
    }
}
