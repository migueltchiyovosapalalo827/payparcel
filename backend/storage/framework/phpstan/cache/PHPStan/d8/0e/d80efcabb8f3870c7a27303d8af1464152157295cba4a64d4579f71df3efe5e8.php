<?php declare(strict_types = 1);

// osfsl-/home/miguelsapalo/payparcel/backend/vendor/composer/../ramsey/uuid/src/Uuid.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Ramsey\Uuid\Uuid
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-7dff4440eb7277d89698a2c27510b03878e43b0559d7fce638f7625416cb68a0-8.4.24-6.70.0.3',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Ramsey\\Uuid\\Uuid',
        'filename' => '/home/miguelsapalo/payparcel/backend/vendor/composer/../ramsey/uuid/src/Uuid.php',
      ),
    ),
    'namespace' => 'Ramsey\\Uuid',
    'name' => 'Ramsey\\Uuid\\Uuid',
    'shortName' => 'Uuid',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Uuid provides constants and static methods for working with and generating UUIDs
 *
 * @immutable
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 47,
    'endLine' => 727,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'Ramsey\\Uuid\\UuidInterface',
    ),
    'traitClassNames' => 
    array (
      0 => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
    ),
    'immediateConstants' => 
    array (
      'NAMESPACE_DNS' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'NAMESPACE_DNS',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'6ba7b810-9dad-11d1-80b4-00c04fd430c8\'',
          'attributes' => 
          array (
            'startLine' => 56,
            'endLine' => 56,
            'startTokenPos' => 187,
            'startFilePos' => 1579,
            'endTokenPos' => 187,
            'endFilePos' => 1616,
          ),
        ),
        'docComment' => '/**
 * When this namespace is specified, the name string is a fully qualified domain name
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-6.6 RFC 9562, 6.6. Namespace ID Usage and Allocation
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 56,
        'endLine' => 56,
        'startColumn' => 5,
        'endColumn' => 72,
      ),
      'NAMESPACE_URL' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'NAMESPACE_URL',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'6ba7b811-9dad-11d1-80b4-00c04fd430c8\'',
          'attributes' => 
          array (
            'startLine' => 63,
            'endLine' => 63,
            'startTokenPos' => 200,
            'startFilePos' => 1855,
            'endTokenPos' => 200,
            'endFilePos' => 1892,
          ),
        ),
        'docComment' => '/**
 * When this namespace is specified, the name string is a URL
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-6.6 RFC 9562, 6.6. Namespace ID Usage and Allocation
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 63,
        'endLine' => 63,
        'startColumn' => 5,
        'endColumn' => 72,
      ),
      'NAMESPACE_OID' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'NAMESPACE_OID',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'6ba7b812-9dad-11d1-80b4-00c04fd430c8\'',
          'attributes' => 
          array (
            'startLine' => 70,
            'endLine' => 70,
            'startTokenPos' => 213,
            'startFilePos' => 2136,
            'endTokenPos' => 213,
            'endFilePos' => 2173,
          ),
        ),
        'docComment' => '/**
 * When this namespace is specified, the name string is an ISO OID
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-6.6 RFC 9562, 6.6. Namespace ID Usage and Allocation
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 70,
        'endLine' => 70,
        'startColumn' => 5,
        'endColumn' => 72,
      ),
      'NAMESPACE_X500' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'NAMESPACE_X500',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'6ba7b814-9dad-11d1-80b4-00c04fd430c8\'',
          'attributes' => 
          array (
            'startLine' => 77,
            'endLine' => 77,
            'startTokenPos' => 226,
            'startFilePos' => 2452,
            'endTokenPos' => 226,
            'endFilePos' => 2489,
          ),
        ),
        'docComment' => '/**
 * When this namespace is specified, the name string is an X.500 DN (in DER or a text output format)
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-6.6 RFC 9562, 6.6. Namespace ID Usage and Allocation
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 77,
        'endLine' => 77,
        'startColumn' => 5,
        'endColumn' => 73,
      ),
      'NIL' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'NIL',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'00000000-0000-0000-0000-000000000000\'',
          'attributes' => 
          array (
            'startLine' => 84,
            'endLine' => 84,
            'startTokenPos' => 239,
            'startFilePos' => 2724,
            'endTokenPos' => 239,
            'endFilePos' => 2761,
          ),
        ),
        'docComment' => '/**
 * The Nil UUID is a special form of UUID that is specified to have all 128 bits set to zero
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-5.9 RFC 9562, 5.9. Nil UUID
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 84,
        'endLine' => 84,
        'startColumn' => 5,
        'endColumn' => 62,
      ),
      'MAX' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'MAX',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'ffffffff-ffff-ffff-ffff-ffffffffffff\'',
          'attributes' => 
          array (
            'startLine' => 91,
            'endLine' => 91,
            'startTokenPos' => 252,
            'startFilePos' => 2997,
            'endTokenPos' => 252,
            'endFilePos' => 3034,
          ),
        ),
        'docComment' => '/**
 * The Max UUID is a special form of UUID that is specified to have all 128 bits set to one
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-5.10 RFC 9562, 5.10. Max UUID
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 91,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 62,
      ),
      'RESERVED_NCS' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'RESERVED_NCS',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '0',
          'attributes' => 
          array (
            'startLine' => 98,
            'endLine' => 98,
            'startTokenPos' => 265,
            'startFilePos' => 3239,
            'endTokenPos' => 265,
            'endFilePos' => 3239,
          ),
        ),
        'docComment' => '/**
 * Variant: reserved, NCS backward compatibility
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.1 RFC 9562, 4.1. Variant Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 98,
        'endLine' => 98,
        'startColumn' => 5,
        'endColumn' => 34,
      ),
      'RFC_4122' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'RFC_4122',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 106,
            'endLine' => 106,
            'startTokenPos' => 278,
            'startFilePos' => 3488,
            'endTokenPos' => 278,
            'endFilePos' => 3488,
          ),
        ),
        'docComment' => '/**
 * Variant: the UUID layout specified in RFC 9562 (formerly RFC 4122)
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.1 RFC 9562, 4.1. Variant Field
 * @see Uuid::RFC_9562
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 106,
        'endLine' => 106,
        'startColumn' => 5,
        'endColumn' => 30,
      ),
      'RFC_9562' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'RFC_9562',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 113,
            'endLine' => 113,
            'startTokenPos' => 291,
            'startFilePos' => 3710,
            'endTokenPos' => 291,
            'endFilePos' => 3710,
          ),
        ),
        'docComment' => '/**
 * Variant: the UUID layout specified in RFC 9562 (formerly RFC 4122)
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.1 RFC 9562, 4.1. Variant Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 113,
        'endLine' => 113,
        'startColumn' => 5,
        'endColumn' => 30,
      ),
      'RESERVED_MICROSOFT' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'RESERVED_MICROSOFT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '6',
          'attributes' => 
          array (
            'startLine' => 120,
            'endLine' => 120,
            'startTokenPos' => 304,
            'startFilePos' => 3939,
            'endTokenPos' => 304,
            'endFilePos' => 3939,
          ),
        ),
        'docComment' => '/**
 * Variant: reserved, Microsoft Corporation backward compatibility
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.1 RFC 9562, 4.1. Variant Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 120,
        'endLine' => 120,
        'startColumn' => 5,
        'endColumn' => 40,
      ),
      'RESERVED_FUTURE' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'RESERVED_FUTURE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '7',
          'attributes' => 
          array (
            'startLine' => 127,
            'endLine' => 127,
            'startTokenPos' => 317,
            'startFilePos' => 4141,
            'endTokenPos' => 317,
            'endFilePos' => 4141,
          ),
        ),
        'docComment' => '/**
 * Variant: reserved for future definition
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.1 RFC 9562, 4.1. Variant Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 127,
        'endLine' => 127,
        'startColumn' => 5,
        'endColumn' => 37,
      ),
      'VALID_PATTERN' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'VALID_PATTERN',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'^[0-9A-Fa-f]{8}-[0-9A-Fa-f]{4}-[0-9A-Fa-f]{4}-[0-9A-Fa-f]{4}-[0-9A-Fa-f]{12}$\'',
          'attributes' => 
          array (
            'startLine' => 132,
            'endLine' => 132,
            'startTokenPos' => 330,
            'startFilePos' => 4266,
            'endTokenPos' => 330,
            'endFilePos' => 4344,
          ),
        ),
        'docComment' => '/**
 * @deprecated Use {@see ValidatorInterface::getPattern()} instead.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 132,
        'endLine' => 132,
        'startColumn' => 5,
        'endColumn' => 113,
      ),
      'UUID_TYPE_TIME' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_TIME',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '1',
          'attributes' => 
          array (
            'startLine' => 139,
            'endLine' => 139,
            'startTokenPos' => 343,
            'startFilePos' => 4537,
            'endTokenPos' => 343,
            'endFilePos' => 4537,
          ),
        ),
        'docComment' => '/**
 * Version 1 (Gregorian time) UUID
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.2 RFC 9562, 4.2. Version Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 139,
        'endLine' => 139,
        'startColumn' => 5,
        'endColumn' => 36,
      ),
      'UUID_TYPE_DCE_SECURITY' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_DCE_SECURITY',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 146,
            'endLine' => 146,
            'startTokenPos' => 356,
            'startFilePos' => 4736,
            'endTokenPos' => 356,
            'endFilePos' => 4736,
          ),
        ),
        'docComment' => '/**
 * Version 2 (DCE Security) UUID
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.2 RFC 9562, 4.2. Version Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 146,
        'endLine' => 146,
        'startColumn' => 5,
        'endColumn' => 44,
      ),
      'UUID_TYPE_IDENTIFIER' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_IDENTIFIER',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 151,
            'endLine' => 151,
            'startTokenPos' => 369,
            'startFilePos' => 4864,
            'endTokenPos' => 369,
            'endFilePos' => 4864,
          ),
        ),
        'docComment' => '/**
 * @deprecated Use {@see Uuid::UUID_TYPE_DCE_SECURITY} instead.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 151,
        'endLine' => 151,
        'startColumn' => 5,
        'endColumn' => 42,
      ),
      'UUID_TYPE_HASH_MD5' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_HASH_MD5',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '3',
          'attributes' => 
          array (
            'startLine' => 158,
            'endLine' => 158,
            'startTokenPos' => 382,
            'startFilePos' => 5077,
            'endTokenPos' => 382,
            'endFilePos' => 5077,
          ),
        ),
        'docComment' => '/**
 * Version 3 (name-based and hashed with MD5) UUID
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.2 RFC 9562, 4.2. Version Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 158,
        'endLine' => 158,
        'startColumn' => 5,
        'endColumn' => 40,
      ),
      'UUID_TYPE_RANDOM' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_RANDOM',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '4',
          'attributes' => 
          array (
            'startLine' => 165,
            'endLine' => 165,
            'startTokenPos' => 395,
            'startFilePos' => 5264,
            'endTokenPos' => 395,
            'endFilePos' => 5264,
          ),
        ),
        'docComment' => '/**
 * Version 4 (random) UUID
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.2 RFC 9562, 4.2. Version Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 165,
        'endLine' => 165,
        'startColumn' => 5,
        'endColumn' => 38,
      ),
      'UUID_TYPE_HASH_SHA1' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_HASH_SHA1',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '5',
          'attributes' => 
          array (
            'startLine' => 172,
            'endLine' => 172,
            'startTokenPos' => 408,
            'startFilePos' => 5479,
            'endTokenPos' => 408,
            'endFilePos' => 5479,
          ),
        ),
        'docComment' => '/**
 * Version 5 (name-based and hashed with SHA1) UUID
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.2 RFC 9562, 4.2. Version Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 172,
        'endLine' => 172,
        'startColumn' => 5,
        'endColumn' => 41,
      ),
      'UUID_TYPE_PEABODY' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_PEABODY',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '6',
          'attributes' => 
          array (
            'startLine' => 177,
            'endLine' => 177,
            'startTokenPos' => 421,
            'startFilePos' => 5606,
            'endTokenPos' => 421,
            'endFilePos' => 5606,
          ),
        ),
        'docComment' => '/**
 * @deprecated Use {@see Uuid::UUID_TYPE_REORDERED_TIME} instead.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 177,
        'endLine' => 177,
        'startColumn' => 5,
        'endColumn' => 39,
      ),
      'UUID_TYPE_REORDERED_TIME' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_REORDERED_TIME',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '6',
          'attributes' => 
          array (
            'startLine' => 184,
            'endLine' => 184,
            'startTokenPos' => 434,
            'startFilePos' => 5819,
            'endTokenPos' => 434,
            'endFilePos' => 5819,
          ),
        ),
        'docComment' => '/**
 * Version 6 (reordered Gregorian time) UUID
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.2 RFC 9562, 4.2. Version Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 184,
        'endLine' => 184,
        'startColumn' => 5,
        'endColumn' => 46,
      ),
      'UUID_TYPE_UNIX_TIME' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_UNIX_TIME',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '7',
          'attributes' => 
          array (
            'startLine' => 191,
            'endLine' => 191,
            'startTokenPos' => 447,
            'startFilePos' => 6018,
            'endTokenPos' => 447,
            'endFilePos' => 6018,
          ),
        ),
        'docComment' => '/**
 * Version 7 (Unix Epoch time) UUID
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.2 RFC 9562, 4.2. Version Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 191,
        'endLine' => 191,
        'startColumn' => 5,
        'endColumn' => 41,
      ),
      'UUID_TYPE_CUSTOM' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'UUID_TYPE_CUSTOM',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '8',
          'attributes' => 
          array (
            'startLine' => 198,
            'endLine' => 198,
            'startTokenPos' => 460,
            'startFilePos' => 6212,
            'endTokenPos' => 460,
            'endFilePos' => 6212,
          ),
        ),
        'docComment' => '/**
 * Version 8 (custom format) UUID
 *
 * @link https://www.rfc-editor.org/rfc/rfc9562#section-4.2 RFC 9562, 4.2. Version Field
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 198,
        'endLine' => 198,
        'startColumn' => 5,
        'endColumn' => 38,
      ),
      'DCE_DOMAIN_PERSON' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'DCE_DOMAIN_PERSON',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '0',
          'attributes' => 
          array (
            'startLine' => 205,
            'endLine' => 205,
            'startTokenPos' => 473,
            'startFilePos' => 6425,
            'endTokenPos' => 473,
            'endFilePos' => 6425,
          ),
        ),
        'docComment' => '/**
 * DCE Security principal domain
 *
 * @link https://pubs.opengroup.org/onlinepubs/9696989899/chap11.htm#tagcjh_14_05_01_01 DCE 1.1, §11.5.1.1
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 205,
        'endLine' => 205,
        'startColumn' => 5,
        'endColumn' => 39,
      ),
      'DCE_DOMAIN_GROUP' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'DCE_DOMAIN_GROUP',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '1',
          'attributes' => 
          array (
            'startLine' => 212,
            'endLine' => 212,
            'startTokenPos' => 486,
            'startFilePos' => 6633,
            'endTokenPos' => 486,
            'endFilePos' => 6633,
          ),
        ),
        'docComment' => '/**
 * DCE Security group domain
 *
 * @link https://pubs.opengroup.org/onlinepubs/9696989899/chap11.htm#tagcjh_14_05_01_01 DCE 1.1, §11.5.1.1
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 212,
        'endLine' => 212,
        'startColumn' => 5,
        'endColumn' => 38,
      ),
      'DCE_DOMAIN_ORG' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'DCE_DOMAIN_ORG',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 219,
            'endLine' => 219,
            'startTokenPos' => 499,
            'startFilePos' => 6846,
            'endTokenPos' => 499,
            'endFilePos' => 6846,
          ),
        ),
        'docComment' => '/**
 * DCE Security organization domain
 *
 * @link https://pubs.opengroup.org/onlinepubs/9696989899/chap11.htm#tagcjh_14_05_01_01 DCE 1.1, §11.5.1.1
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 219,
        'endLine' => 219,
        'startColumn' => 5,
        'endColumn' => 36,
      ),
      'DCE_DOMAIN_NAMES' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'DCE_DOMAIN_NAMES',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[self::DCE_DOMAIN_PERSON => \'person\', self::DCE_DOMAIN_GROUP => \'group\', self::DCE_DOMAIN_ORG => \'org\']',
          'attributes' => 
          array (
            'startLine' => 226,
            'endLine' => 230,
            'startTokenPos' => 512,
            'startFilePos' => 7061,
            'endTokenPos' => 541,
            'endFilePos' => 7194,
          ),
        ),
        'docComment' => '/**
 * DCE Security domain string names
 *
 * @link https://pubs.opengroup.org/onlinepubs/9696989899/chap11.htm#tagcjh_14_05_01_01 DCE 1.1, §11.5.1.1
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 226,
        'endLine' => 230,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
    ),
    'immediateProperties' => 
    array (
      'factory' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'factory',
        'modifiers' => 20,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
          'data' => 
          array (
            'types' => 
            array (
              0 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'Ramsey\\Uuid\\UuidFactoryInterface',
                  'isIdentifier' => false,
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'null',
                  'isIdentifier' => true,
                ),
              ),
            ),
          ),
        ),
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 235,
            'endLine' => 235,
            'startTokenPos' => 557,
            'startFilePos' => 7327,
            'endTokenPos' => 557,
            'endFilePos' => 7330,
          ),
        ),
        'docComment' => '/**
 * @phpstan-ignore property.readOnlyByPhpDocDefaultValue
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 235,
        'endLine' => 235,
        'startColumn' => 5,
        'endColumn' => 57,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'factoryReplaced' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'factoryReplaced',
        'modifiers' => 20,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 242,
            'endLine' => 242,
            'startTokenPos' => 572,
            'startFilePos' => 7621,
            'endTokenPos' => 572,
            'endFilePos' => 7625,
          ),
        ),
        'docComment' => '/**
 * @var bool flag to detect if the UUID factory was replaced internally, which disables all optimizations for the
 *     default/happy path internal scenarios
 * @phpstan-ignore property.readOnlyByPhpDocDefaultValue
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 242,
        'endLine' => 242,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'codec' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'codec',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\Codec\\CodecInterface',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 244,
        'endLine' => 244,
        'startColumn' => 5,
        'endColumn' => 36,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'numberConverter' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'numberConverter',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\Converter\\NumberConverterInterface',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 245,
        'endLine' => 245,
        'startColumn' => 5,
        'endColumn' => 56,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'fields' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'fields',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\Rfc4122\\FieldsInterface',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 246,
        'endLine' => 246,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'timeConverter' => 
      array (
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'name' => 'timeConverter',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\Converter\\TimeConverterInterface',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 247,
        'endLine' => 247,
        'startColumn' => 5,
        'endColumn' => 52,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
          'fields' => 
          array (
            'name' => 'fields',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Ramsey\\Uuid\\Rfc4122\\FieldsInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 271,
            'endLine' => 271,
            'startColumn' => 9,
            'endColumn' => 38,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'numberConverter' => 
          array (
            'name' => 'numberConverter',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Ramsey\\Uuid\\Converter\\NumberConverterInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 272,
            'endLine' => 272,
            'startColumn' => 9,
            'endColumn' => 49,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'codec' => 
          array (
            'name' => 'codec',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Ramsey\\Uuid\\Codec\\CodecInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 273,
            'endLine' => 273,
            'startColumn' => 9,
            'endColumn' => 29,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
          'timeConverter' => 
          array (
            'name' => 'timeConverter',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Ramsey\\Uuid\\Converter\\TimeConverterInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 274,
            'endLine' => 274,
            'startColumn' => 9,
            'endColumn' => 45,
            'parameterIndex' => 3,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a universally unique identifier (UUID) from an array of fields
 *
 * Unless you\'re making advanced use of this library to generate identifiers that deviate from RFC 9562 (formerly
 * RFC 4122), you probably do not want to instantiate a UUID directly. Use the static methods, instead:
 *
 * ```
 * use Ramsey\\Uuid\\Uuid;
 *
 * $timeBasedUuid = Uuid::uuid1();
 * $namespaceMd5Uuid = Uuid::uuid3(Uuid::NAMESPACE_URL, \'http://php.net/\');
 * $randomUuid = Uuid::uuid4();
 * $namespaceSha1Uuid = Uuid::uuid5(Uuid::NAMESPACE_URL, \'http://php.net/\');
 * ```
 *
 * @param Rfc4122FieldsInterface $fields The fields from which to construct a UUID
 * @param NumberConverterInterface $numberConverter The number converter to use for converting hex values to/from integers
 * @param CodecInterface $codec The codec to use when encoding or decoding UUID strings
 * @param TimeConverterInterface $timeConverter The time converter to use for converting timestamps extracted from a
 *     UUID to unix timestamps
 */',
        'startLine' => 270,
        'endLine' => 280,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      '__toString' => 
      array (
        'name' => '__toString',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return non-empty-string
 */',
        'startLine' => 285,
        'endLine' => 288,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'jsonSerialize' => 
      array (
        'name' => 'jsonSerialize',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Converts the UUID to a string for JSON serialization
 */',
        'startLine' => 293,
        'endLine' => 296,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'serialize' => 
      array (
        'name' => 'serialize',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Converts the UUID to a string for PHP serialization
 */',
        'startLine' => 301,
        'endLine' => 304,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      '__serialize' => 
      array (
        'name' => '__serialize',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return array{bytes: string}
 */',
        'startLine' => 309,
        'endLine' => 312,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'unserialize' => 
      array (
        'name' => 'unserialize',
        'parameters' => 
        array (
          'data' => 
          array (
            'name' => 'data',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 319,
            'endLine' => 319,
            'startColumn' => 33,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Re-constructs the object from its serialized form
 *
 * @param string $data The serialized PHP string to unserialize into a UuidInterface instance
 */',
        'startLine' => 319,
        'endLine' => 340,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      '__unserialize' => 
      array (
        'name' => '__unserialize',
        'parameters' => 
        array (
          'data' => 
          array (
            'name' => 'data',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'array',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 345,
            'endLine' => 345,
            'startColumn' => 35,
            'endColumn' => 45,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param array{bytes?: string} $data
 */',
        'startLine' => 345,
        'endLine' => 354,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'compareTo' => 
      array (
        'name' => 'compareTo',
        'parameters' => 
        array (
          'other' => 
          array (
            'name' => 'other',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Ramsey\\Uuid\\UuidInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 356,
            'endLine' => 356,
            'startColumn' => 31,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 356,
        'endLine' => 369,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'equals' => 
      array (
        'name' => 'equals',
        'parameters' => 
        array (
          'other' => 
          array (
            'name' => 'other',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'object',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 371,
            'endLine' => 371,
            'startColumn' => 28,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 371,
        'endLine' => 378,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'getBytes' => 
      array (
        'name' => 'getBytes',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return non-empty-string
 */',
        'startLine' => 383,
        'endLine' => 386,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'getFields' => 
      array (
        'name' => 'getFields',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\Fields\\FieldsInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 388,
        'endLine' => 391,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'getHex' => 
      array (
        'name' => 'getHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\Type\\Hexadecimal',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 393,
        'endLine' => 396,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'getInteger' => 
      array (
        'name' => 'getInteger',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\Type\\Integer',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 398,
        'endLine' => 401,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'getUrn' => 
      array (
        'name' => 'getUrn',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 403,
        'endLine' => 406,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'toString' => 
      array (
        'name' => 'toString',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return non-empty-string
 */',
        'startLine' => 411,
        'endLine' => 414,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'getFactory' => 
      array (
        'name' => 'getFactory',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidFactoryInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the factory used to create UUIDs
 */',
        'startLine' => 419,
        'endLine' => 426,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'setFactory' => 
      array (
        'name' => 'setFactory',
        'parameters' => 
        array (
          'factory' => 
          array (
            'name' => 'factory',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Ramsey\\Uuid\\UuidFactoryInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 433,
            'endLine' => 433,
            'startColumn' => 39,
            'endColumn' => 67,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Sets the factory used to create UUIDs
 *
 * @param UuidFactoryInterface $factory A factory that will be used by this class to create UUIDs
 */',
        'startLine' => 433,
        'endLine' => 441,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'fromBytes' => 
      array (
        'name' => 'fromBytes',
        'parameters' => 
        array (
          'bytes' => 
          array (
            'name' => 'bytes',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 454,
            'endLine' => 454,
            'startColumn' => 38,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a UUID from a byte string
 *
 * @param string $bytes A binary string
 *
 * @return UuidInterface A UuidInterface instance created from a binary string representation
 *
 * @throws InvalidArgumentException
 *
 * @pure
 */',
        'startLine' => 454,
        'endLine' => 476,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'fromString' => 
      array (
        'name' => 'fromString',
        'parameters' => 
        array (
          'uuid' => 
          array (
            'name' => 'uuid',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 489,
            'endLine' => 489,
            'startColumn' => 39,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a UUID from the string standard representation
 *
 * @param string $uuid A hexadecimal string
 *
 * @return UuidInterface A UuidInterface instance created from a hexadecimal string representation
 *
 * @throws InvalidArgumentException
 *
 * @pure
 */',
        'startLine' => 489,
        'endLine' => 500,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'fromDateTime' => 
      array (
        'name' => 'fromDateTime',
        'parameters' => 
        array (
          'dateTime' => 
          array (
            'name' => 'dateTime',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'DateTimeInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 513,
            'endLine' => 513,
            'startColumn' => 9,
            'endColumn' => 35,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'node' => 
          array (
            'name' => 'node',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 514,
                'endLine' => 514,
                'startTokenPos' => 1699,
                'startFilePos' => 16149,
                'endTokenPos' => 1699,
                'endFilePos' => 16152,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'Ramsey\\Uuid\\Type\\Hexadecimal',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 514,
            'endLine' => 514,
            'startColumn' => 9,
            'endColumn' => 33,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'clockSeq' => 
          array (
            'name' => 'clockSeq',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 515,
                'endLine' => 515,
                'startTokenPos' => 1709,
                'startFilePos' => 16180,
                'endTokenPos' => 1709,
                'endFilePos' => 16183,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 515,
            'endLine' => 515,
            'startColumn' => 9,
            'endColumn' => 29,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a UUID from a DateTimeInterface instance
 *
 * @param DateTimeInterface $dateTime The date and time
 * @param Hexadecimal | null $node A 48-bit number representing the hardware address
 * @param int | null $clockSeq A 14-bit number used to help avoid duplicates that could arise when the clock is set
 *     backwards in time or if the node ID changes
 *
 * @return UuidInterface A UuidInterface instance that represents a version 1 UUID created from a DateTimeInterface instance
 */',
        'startLine' => 512,
        'endLine' => 518,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'fromHexadecimal' => 
      array (
        'name' => 'fromHexadecimal',
        'parameters' => 
        array (
          'hex' => 
          array (
            'name' => 'hex',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Ramsey\\Uuid\\Type\\Hexadecimal',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 531,
            'endLine' => 531,
            'startColumn' => 44,
            'endColumn' => 59,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a UUID from the Hexadecimal object
 *
 * @param Hexadecimal $hex Hexadecimal object representing a hexadecimal number
 *
 * @return UuidInterface A UuidInterface instance created from the Hexadecimal object representing a hexadecimal number
 *
 * @throws InvalidArgumentException
 *
 * @pure
 */',
        'startLine' => 531,
        'endLine' => 546,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'fromInteger' => 
      array (
        'name' => 'fromInteger',
        'parameters' => 
        array (
          'integer' => 
          array (
            'name' => 'integer',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 559,
            'endLine' => 559,
            'startColumn' => 40,
            'endColumn' => 54,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a UUID from a 128-bit integer string
 *
 * @param string $integer String representation of 128-bit integer
 *
 * @return UuidInterface A UuidInterface instance created from the string representation of a 128-bit integer
 *
 * @throws InvalidArgumentException
 *
 * @pure
 */',
        'startLine' => 559,
        'endLine' => 563,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'isValid' => 
      array (
        'name' => 'isValid',
        'parameters' => 
        array (
          'uuid' => 
          array (
            'name' => 'uuid',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 576,
            'endLine' => 576,
            'startColumn' => 36,
            'endColumn' => 47,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns true if the provided string is a valid UUID
 *
 * @param string $uuid A string to validate as a UUID
 *
 * @return bool True if the string is a valid UUID, false otherwise
 *
 * @phpstan-assert-if-true =non-empty-string $uuid
 *
 * @pure
 */',
        'startLine' => 576,
        'endLine' => 580,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'uuid1' => 
      array (
        'name' => 'uuid1',
        'parameters' => 
        array (
          'node' => 
          array (
            'name' => 'node',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 592,
                'endLine' => 592,
                'startTokenPos' => 1926,
                'startFilePos' => 18947,
                'endTokenPos' => 1926,
                'endFilePos' => 18950,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 592,
            'endLine' => 592,
            'startColumn' => 34,
            'endColumn' => 45,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'clockSeq' => 
          array (
            'name' => 'clockSeq',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 592,
                'endLine' => 592,
                'startTokenPos' => 1936,
                'startFilePos' => 18970,
                'endTokenPos' => 1936,
                'endFilePos' => 18973,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 592,
            'endLine' => 592,
            'startColumn' => 48,
            'endColumn' => 68,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a version 1 (Gregorian time) UUID from a host ID, sequence number, and the current time
 *
 * @param Hexadecimal | int | string | null $node A 48-bit number representing the hardware address; this number may
 *     be represented as an integer or a hexadecimal string
 * @param int | null $clockSeq A 14-bit number used to help avoid duplicates that could arise when the clock is set
 *     backwards in time or if the node ID changes
 *
 * @return UuidInterface A UuidInterface instance that represents a version 1 UUID
 */',
        'startLine' => 592,
        'endLine' => 595,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'uuid2' => 
      array (
        'name' => 'uuid2',
        'parameters' => 
        array (
          'localDomain' => 
          array (
            'name' => 'localDomain',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'int',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 612,
            'endLine' => 612,
            'startColumn' => 9,
            'endColumn' => 24,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'localIdentifier' => 
          array (
            'name' => 'localIdentifier',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 613,
                'endLine' => 613,
                'startTokenPos' => 1986,
                'startFilePos' => 20151,
                'endTokenPos' => 1986,
                'endFilePos' => 20154,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'Ramsey\\Uuid\\Type\\Integer',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 613,
            'endLine' => 613,
            'startColumn' => 9,
            'endColumn' => 46,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'node' => 
          array (
            'name' => 'node',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 614,
                'endLine' => 614,
                'startTokenPos' => 1996,
                'startFilePos' => 20186,
                'endTokenPos' => 1996,
                'endFilePos' => 20189,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'Ramsey\\Uuid\\Type\\Hexadecimal',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 614,
            'endLine' => 614,
            'startColumn' => 9,
            'endColumn' => 33,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'clockSeq' => 
          array (
            'name' => 'clockSeq',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 615,
                'endLine' => 615,
                'startTokenPos' => 2006,
                'startFilePos' => 20217,
                'endTokenPos' => 2006,
                'endFilePos' => 20220,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 615,
            'endLine' => 615,
            'startColumn' => 9,
            'endColumn' => 29,
            'parameterIndex' => 3,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a version 2 (DCE Security) UUID from a local domain, local identifier, host ID, clock sequence, and the current time
 *
 * @param int $localDomain The local domain to use when generating bytes, according to DCE Security
 * @param IntegerObject | null $localIdentifier The local identifier for the given domain; this may be a UID or GID
 *     on POSIX systems, if the local domain is "person" or "group," or it may be a site-defined identifier if the
 *     local domain is "org"
 * @param Hexadecimal | null $node A 48-bit number representing the hardware address
 * @param int | null $clockSeq A 14-bit number used to help avoid duplicates that could arise when the clock is set
 *     backwards in time or if the node ID changes (in a version 2 UUID, the lower 8 bits of this number are
 *     replaced with the domain).
 *
 * @return UuidInterface A UuidInterface instance that represents a version 2 UUID
 */',
        'startLine' => 611,
        'endLine' => 618,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'uuid3' => 
      array (
        'name' => 'uuid3',
        'parameters' => 
        array (
          'ns' => 
          array (
            'name' => 'ns',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 630,
            'endLine' => 630,
            'startColumn' => 34,
            'endColumn' => 36,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 630,
            'endLine' => 630,
            'startColumn' => 39,
            'endColumn' => 50,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a version 3 (name-based) UUID based on the MD5 hash of a namespace ID and a name
 *
 * @param UuidInterface | string $ns The namespace (must be a valid UUID)
 * @param string $name The name to use for creating a UUID
 *
 * @return UuidInterface A UuidInterface instance that represents a version 3 UUID
 *
 * @pure
 */',
        'startLine' => 630,
        'endLine' => 634,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'uuid4' => 
      array (
        'name' => 'uuid4',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a version 4 (random) UUID
 *
 * @return UuidInterface A UuidInterface instance that represents a version 4 UUID
 */',
        'startLine' => 641,
        'endLine' => 644,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'uuid5' => 
      array (
        'name' => 'uuid5',
        'parameters' => 
        array (
          'ns' => 
          array (
            'name' => 'ns',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 656,
            'endLine' => 656,
            'startColumn' => 34,
            'endColumn' => 36,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 656,
            'endLine' => 656,
            'startColumn' => 39,
            'endColumn' => 50,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a version 5 (name-based) UUID based on the SHA-1 hash of a namespace ID and a name
 *
 * @param UuidInterface | string $ns The namespace (must be a valid UUID)
 * @param string $name The name to use for creating a UUID
 *
 * @return UuidInterface A UuidInterface instance that represents a version 5 UUID
 *
 * @pure
 */',
        'startLine' => 656,
        'endLine' => 660,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'uuid6' => 
      array (
        'name' => 'uuid6',
        'parameters' => 
        array (
          'node' => 
          array (
            'name' => 'node',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 672,
                'endLine' => 672,
                'startTokenPos' => 2178,
                'startFilePos' => 22291,
                'endTokenPos' => 2178,
                'endFilePos' => 22294,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'Ramsey\\Uuid\\Type\\Hexadecimal',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 672,
            'endLine' => 672,
            'startColumn' => 9,
            'endColumn' => 33,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'clockSeq' => 
          array (
            'name' => 'clockSeq',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 673,
                'endLine' => 673,
                'startTokenPos' => 2188,
                'startFilePos' => 22322,
                'endTokenPos' => 2188,
                'endFilePos' => 22325,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 673,
            'endLine' => 673,
            'startColumn' => 9,
            'endColumn' => 29,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a version 6 (reordered Gregorian time) UUID from a host ID, sequence number, and the current time
 *
 * @param Hexadecimal | null $node A 48-bit number representing the hardware address
 * @param int | null $clockSeq A 14-bit number used to help avoid duplicates that could arise when the clock is set
 *     backwards in time or if the node ID changes
 *
 * @return UuidInterface A UuidInterface instance that represents a version 6 UUID
 */',
        'startLine' => 671,
        'endLine' => 676,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'uuid7' => 
      array (
        'name' => 'uuid7',
        'parameters' => 
        array (
          'dateTime' => 
          array (
            'name' => 'dateTime',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 686,
                'endLine' => 686,
                'startTokenPos' => 2233,
                'startFilePos' => 22839,
                'endTokenPos' => 2233,
                'endFilePos' => 22842,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'DateTimeInterface',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 686,
            'endLine' => 686,
            'startColumn' => 34,
            'endColumn' => 68,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a version 7 (Unix Epoch time) UUID
 *
 * @param DateTimeInterface | null $dateTime An optional date/time from which to create the version 7 UUID. If not
 *     provided, the UUID is generated using the current date/time.
 *
 * @return UuidInterface A UuidInterface instance that represents a version 7 UUID
 */',
        'startLine' => 686,
        'endLine' => 696,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
      'uuid8' => 
      array (
        'name' => 'uuid8',
        'parameters' => 
        array (
          'bytes' => 
          array (
            'name' => 'bytes',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 712,
            'endLine' => 712,
            'startColumn' => 34,
            'endColumn' => 46,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\UuidInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a version 8 (custom format) UUID
 *
 * The bytes provided may contain any value according to your application\'s needs. Be aware, however, that other
 * applications may not understand the semantics of the value.
 *
 * @param string $bytes A 16-byte octet string. This is an open blob of data that you may fill with 128 bits of
 *     information. Be aware, however, bits 48 through 51 will be replaced with the UUID version field, and bits 64
 *     and 65 will be replaced with the UUID variant. You MUST NOT rely on these bits for your application needs.
 *
 * @return UuidInterface A UuidInterface instance that represents a version 8 UUID
 *
 * @pure
 */',
        'startLine' => 712,
        'endLine' => 726,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\Uuid',
        'implementingClassName' => 'Ramsey\\Uuid\\Uuid',
        'currentClassName' => 'Ramsey\\Uuid\\Uuid',
        'aliasName' => NULL,
      ),
    ),
    'traitsData' => 
    array (
      'aliases' => 
      array (
      ),
      'modifiers' => 
      array (
      ),
      'precedences' => 
      array (
      ),
      'hashes' => 
      array (
      ),
    ),
  ),
));