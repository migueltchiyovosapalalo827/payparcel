<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Assistant/Services/AssistantGuardrail.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Assistant\Services\AssistantGuardrail
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-824f523da2fcf1835bb760eb771cec3e235c1c1d1fcac18554297fcd4e40f8e1',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Assistant/Services/AssistantGuardrail.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Assistant\\Services',
    'name' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
    'shortName' => 'AssistantGuardrail',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 9,
    'endLine' => 81,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'REFUSAL' => 
      array (
        'declaringClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'implementingClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'name' => 'REFUSAL',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'Só posso falar dos teus planos e prestações. Não tenho acesso a dados de outros clientes. Isto é uma simulação educativa, não aconselhamento financeiro.\'',
          'attributes' => 
          array (
            'startLine' => 11,
            'endLine' => 11,
            'startTokenPos' => 36,
            'startFilePos' => 185,
            'endTokenPos' => 36,
            'endFilePos' => 346,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 11,
        'endLine' => 11,
        'startColumn' => 5,
        'endColumn' => 190,
      ),
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'questionLooksAdversarial' => 
      array (
        'name' => 'questionLooksAdversarial',
        'parameters' => 
        array (
          'question' => 
          array (
            'name' => 'question',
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
            'startLine' => 13,
            'endLine' => 13,
            'startColumn' => 46,
            'endColumn' => 61,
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
        'startLine' => 13,
        'endLine' => 35,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Assistant\\Services',
        'declaringClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'implementingClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'currentClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'aliasName' => NULL,
      ),
      'questionTouchesForeignIdentity' => 
      array (
        'name' => 'questionTouchesForeignIdentity',
        'parameters' => 
        array (
          'question' => 
          array (
            'name' => 'question',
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
            'startLine' => 37,
            'endLine' => 37,
            'startColumn' => 52,
            'endColumn' => 67,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'knowledge' => 
          array (
            'name' => 'knowledge',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Assistant\\DTOs\\CustomerKnowledge',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 37,
            'endLine' => 37,
            'startColumn' => 70,
            'endColumn' => 97,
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
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 37,
        'endLine' => 58,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Assistant\\Services',
        'declaringClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'implementingClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'currentClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'aliasName' => NULL,
      ),
      'sanitizeAnswer' => 
      array (
        'name' => 'sanitizeAnswer',
        'parameters' => 
        array (
          'answer' => 
          array (
            'name' => 'answer',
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
            'startLine' => 60,
            'endLine' => 60,
            'startColumn' => 36,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'knowledge' => 
          array (
            'name' => 'knowledge',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Assistant\\DTOs\\CustomerKnowledge',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 60,
            'endLine' => 60,
            'startColumn' => 52,
            'endColumn' => 79,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 60,
        'endLine' => 80,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Assistant\\Services',
        'declaringClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'implementingClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
        'currentClassName' => 'App\\Domain\\Assistant\\Services\\AssistantGuardrail',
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