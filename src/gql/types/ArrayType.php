<?php
namespace verbb\hyper\gql\types;

use craft\gql\GqlEntityRegistry;

use GraphQL\Type\Definition\ScalarType;

/**
 * Structured custom attributes, registered under the name it has in the schema so lazily loaded schemas can resolve it.
 */
class ArrayType extends ScalarType
{
    // Static Methods
    // =========================================================================

    public static function getType()
    {
        return GqlEntityRegistry::getEntity(self::getName()) ?: GqlEntityRegistry::createEntity(self::getName(), new self(['name' => self::getName()]));
    }

    public static function getName(): string
    {
        return 'HyperArrayType';
    }


    // Public Methods
    // =========================================================================

    public function serialize($value)
    {
        if (!is_array($value)) {
            $value->toArray();
        }

        return $value;
    }

    public function parseValue($value)
    {
        return $value;
    }

    public function parseLiteral($valueNode, array $variables = null)
    {
        return $valueNode;
    }
}
