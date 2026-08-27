<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '5f0cb922f161979946031e3b34b1879f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Auth\\Models',
         'uses' => 
        array (
          'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
          'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
          'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'userfactory' => 'Database\\Factories\\UserFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
          'notifiable' => 'Illuminate\\Notifications\\Notifiable',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'ec41e4d50d8600adb6fd0985dfa4a9de' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Laravel\\Sanctum',
         'uses' => 
        array (
          'datetimeinterface' => 'DateTimeInterface',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
          'TToken' => 
          array (
            0 => '@template',
            1 => 
            \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
               'name' => 'TToken',
               'bound' => 
              \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                 'name' => '\\Laravel\\Sanctum\\Contracts\\HasAbilities',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
               'default' => 
              \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                 'name' => '\\Laravel\\Sanctum\\PersonalAccessToken',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
               'lowerBound' => NULL,
               'description' => '',
               'attributes' => 
              array (
                'startLine' => 2,
                'endLine' => 2,
              ),
            )),
          ),
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Laravel\\Sanctum\\HasApiTokens',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'a08b5842231d6539e0d827f348286687' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Laravel\\Sanctum',
         'uses' => 
        array (
          'datetimeinterface' => 'DateTimeInterface',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'tokens',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Laravel\\Sanctum',
           'uses' => 
          array (
            'datetimeinterface' => 'DateTimeInterface',
            'str' => 'Illuminate\\Support\\Str',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TToken' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TToken',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\Contracts\\HasAbilities',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\PersonalAccessToken',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Laravel\\Sanctum\\HasApiTokens',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '5a13d44a6c025ff84f11970b6afc1359' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Laravel\\Sanctum',
         'uses' => 
        array (
          'datetimeinterface' => 'DateTimeInterface',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'tokenCan',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Laravel\\Sanctum',
           'uses' => 
          array (
            'datetimeinterface' => 'DateTimeInterface',
            'str' => 'Illuminate\\Support\\Str',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TToken' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TToken',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\Contracts\\HasAbilities',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\PersonalAccessToken',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Laravel\\Sanctum\\HasApiTokens',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '0d6a40d166f6f7b5e9740b24a2f67a86' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Laravel\\Sanctum',
         'uses' => 
        array (
          'datetimeinterface' => 'DateTimeInterface',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'tokenCant',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Laravel\\Sanctum',
           'uses' => 
          array (
            'datetimeinterface' => 'DateTimeInterface',
            'str' => 'Illuminate\\Support\\Str',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TToken' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TToken',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\Contracts\\HasAbilities',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\PersonalAccessToken',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Laravel\\Sanctum\\HasApiTokens',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'ba1b1ca6a502dfae023ad1bdb00a1a34' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Laravel\\Sanctum',
         'uses' => 
        array (
          'datetimeinterface' => 'DateTimeInterface',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'createToken',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Laravel\\Sanctum',
           'uses' => 
          array (
            'datetimeinterface' => 'DateTimeInterface',
            'str' => 'Illuminate\\Support\\Str',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TToken' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TToken',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\Contracts\\HasAbilities',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\PersonalAccessToken',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Laravel\\Sanctum\\HasApiTokens',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '37a3b7fb75c92628d96170400944f4d0' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Laravel\\Sanctum',
         'uses' => 
        array (
          'datetimeinterface' => 'DateTimeInterface',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'generateTokenString',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Laravel\\Sanctum',
           'uses' => 
          array (
            'datetimeinterface' => 'DateTimeInterface',
            'str' => 'Illuminate\\Support\\Str',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TToken' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TToken',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\Contracts\\HasAbilities',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\PersonalAccessToken',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Laravel\\Sanctum\\HasApiTokens',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '028219fc4ebbea8ddac4e59cbfade9ad' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Laravel\\Sanctum',
         'uses' => 
        array (
          'datetimeinterface' => 'DateTimeInterface',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'currentAccessToken',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Laravel\\Sanctum',
           'uses' => 
          array (
            'datetimeinterface' => 'DateTimeInterface',
            'str' => 'Illuminate\\Support\\Str',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TToken' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TToken',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\Contracts\\HasAbilities',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\PersonalAccessToken',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Laravel\\Sanctum\\HasApiTokens',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '009ad0c62b1e44e88abd52a64e1932d4' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Laravel\\Sanctum',
         'uses' => 
        array (
          'datetimeinterface' => 'DateTimeInterface',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'withAccessToken',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Laravel\\Sanctum',
           'uses' => 
          array (
            'datetimeinterface' => 'DateTimeInterface',
            'str' => 'Illuminate\\Support\\Str',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TToken' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TToken',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\Contracts\\HasAbilities',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Laravel\\Sanctum\\PersonalAccessToken',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Laravel\\Sanctum\\HasApiTokens',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Laravel\\Sanctum\\HasApiTokens',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'e6852de3f535a076ad3aa96b1daedef9' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
          'TFactory' => 
          array (
            0 => '@template',
            1 => 
            \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
               'name' => 'TFactory',
               'bound' => 
              \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                 'name' => '\\Illuminate\\Database\\Eloquent\\Factories\\Factory',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
               'default' => NULL,
               'lowerBound' => NULL,
               'description' => '',
               'attributes' => 
              array (
                'startLine' => 2,
                'endLine' => 2,
              ),
            )),
          ),
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '9dc334778e9c8154e2e0db0e1f7bb9b5' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'factory',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
           'uses' => 
          array (
            'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TFactory' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TFactory',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Illuminate\\Database\\Eloquent\\Factories\\Factory',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => NULL,
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'a5801a0632ff578a8351f522c087068d' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'newFactory',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
           'uses' => 
          array (
            'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TFactory' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TFactory',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Illuminate\\Database\\Eloquent\\Factories\\Factory',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => NULL,
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'c539b1c48fdc08e740c5a98002a05d02' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'getUseFactoryAttribute',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
           'uses' => 
          array (
            'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TFactory' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TFactory',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Illuminate\\Database\\Eloquent\\Factories\\Factory',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => NULL,
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '6ee6c562c2bd5a5a5f1d6fc9fda6808d' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Shared\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '75e7f6ee259e0169a0719382366cfe67' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Shared\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'bootHasUuid',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'cecaa6b65beffa93363a7012fe87f335' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Shared\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'getRouteKeyName',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '10915c3a54f5709023447b4803adcb5b' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Notifications',
         'uses' => 
        array (
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Notifications\\Notifiable',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Notifications\\Notifiable',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '06b777f51c7207609c4d9b275a1035b5' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Notifications',
         'uses' => 
        array (
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Notifications\\HasDatabaseNotifications',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Notifications\\HasDatabaseNotifications',
          3 => 'Illuminate\\Notifications\\Notifiable',
          4 => NULL,
        ),
      )),
      '610638fe2cee02f2eb5973ebe410cfdb' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Notifications',
         'uses' => 
        array (
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'notifications',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Notifications\\HasDatabaseNotifications',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Notifications\\HasDatabaseNotifications',
          3 => 'Illuminate\\Notifications\\Notifiable',
          4 => NULL,
        ),
      )),
      '201fdb248902f2b43bd768c942efd540' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Notifications',
         'uses' => 
        array (
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'readNotifications',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Notifications\\HasDatabaseNotifications',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Notifications\\HasDatabaseNotifications',
          3 => 'Illuminate\\Notifications\\Notifiable',
          4 => NULL,
        ),
      )),
      '48063616cb0be58a86f8ef9c170444b7' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Notifications',
         'uses' => 
        array (
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'unreadNotifications',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Notifications\\HasDatabaseNotifications',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Notifications\\HasDatabaseNotifications',
          3 => 'Illuminate\\Notifications\\Notifiable',
          4 => NULL,
        ),
      )),
      'c1fd085a5b2b1044f92c83baf5df36a8' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Notifications',
         'uses' => 
        array (
          'dispatcher' => 'Illuminate\\Contracts\\Notifications\\Dispatcher',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Notifications\\RoutesNotifications',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Notifications\\RoutesNotifications',
          3 => 'Illuminate\\Notifications\\Notifiable',
          4 => NULL,
        ),
      )),
      '839648a40346e8eb59b9707510807e42' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Notifications',
         'uses' => 
        array (
          'dispatcher' => 'Illuminate\\Contracts\\Notifications\\Dispatcher',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'notify',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Notifications\\RoutesNotifications',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Notifications\\RoutesNotifications',
          3 => 'Illuminate\\Notifications\\Notifiable',
          4 => NULL,
        ),
      )),
      'e340172c0726bf04237d74efe68251d4' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Notifications',
         'uses' => 
        array (
          'dispatcher' => 'Illuminate\\Contracts\\Notifications\\Dispatcher',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'notifyNow',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Notifications\\RoutesNotifications',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Notifications\\RoutesNotifications',
          3 => 'Illuminate\\Notifications\\Notifiable',
          4 => NULL,
        ),
      )),
      '6d06e2782be90f827b8be5b8e2ed8ffb' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Notifications',
         'uses' => 
        array (
          'dispatcher' => 'Illuminate\\Contracts\\Notifications\\Dispatcher',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'routeNotificationFor',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Notifications\\RoutesNotifications',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Notifications\\RoutesNotifications',
          3 => 'Illuminate\\Notifications\\Notifiable',
          4 => NULL,
        ),
      )),
      'b4d660fe2be2f6faee5983151ed37d18' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'de344b1d705fd266d17b245ef49d6a91' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'bootSoftDeletes',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '9742701a7cfd36bdfbba6608b0855f0a' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'initializeSoftDeletes',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'bcfec1b2e12eaaae606ccb572303652b' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'forceDelete',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '7ebda943897271f549df878c8abcbf98' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'forceDeleteQuietly',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '319540934c4eae4bf327c737deceb13d' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'forceDestroy',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'eab434513169dcd45ede32c53bac5592' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'performDeleteOnModel',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '4b631b56801004657d02f8bbb99342d8' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'runSoftDelete',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'b5d3fda020fb509e0f6f1338b7c91c29' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'restore',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '52cbd5c957a2a1868c6512b2e02229d1' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'restoreQuietly',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '5523e7026fdc2cdb46db2b0532e16b9f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'trashed',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '30e99c57b2f9e287860aab8fa61dff0d' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'softDeleted',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '0ce5a7750095b23691268074b50e2202' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'restoring',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '42d0f8a24ac6aa4a80b5b61c3301aa31' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'restored',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '55ab3c75d5a815e5c51da7ed44fcc84f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'forceDeleting',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '75580fbb7a41922d955776fa1458d622' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'forceDeleted',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'efa575fb1e9a6b04748ede84990d8af9' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'isForceDeleting',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      'ed7bf75c4bb870964826ef7ff2f08875' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'getDeletedAtColumn',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '80c9d8fb0d1de66999c6e942b4235f4e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent',
         'uses' => 
        array (
          'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'basecollection' => 'Illuminate\\Support\\Collection',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'getQualifiedDeletedAtColumn',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent',
           'uses' => 
          array (
            'eloquentcollection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'basecollection' => 'Illuminate\\Support\\Collection',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php',
          1 => 'App\\Domain\\Auth\\Models\\User',
          2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          3 => NULL,
          4 => '/** @use HasFactory<UserFactory> */',
        ),
      )),
      '5477887644a9db17d5cc4b3be321df34' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Auth\\Models',
         'uses' => 
        array (
          'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
          'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
          'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'userfactory' => 'Database\\Factories\\UserFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
          'notifiable' => 'Illuminate\\Notifications\\Notifiable',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'casts',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Auth\\Models',
           'uses' => 
          array (
            'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
            'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
            'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
            'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'userfactory' => 'Database\\Factories\\UserFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
            'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
            'notifiable' => 'Illuminate\\Notifications\\Notifiable',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'fc372f61bd8c5dedd01406f24d80af41' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Auth\\Models',
         'uses' => 
        array (
          'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
          'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
          'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'userfactory' => 'Database\\Factories\\UserFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
          'notifiable' => 'Illuminate\\Notifications\\Notifiable',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'newFactory',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Auth\\Models',
           'uses' => 
          array (
            'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
            'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
            'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
            'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'userfactory' => 'Database\\Factories\\UserFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
            'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
            'notifiable' => 'Illuminate\\Notifications\\Notifiable',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '316666f54f5dd7b80fc31d317b373067' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Auth\\Models',
         'uses' => 
        array (
          'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
          'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
          'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'userfactory' => 'Database\\Factories\\UserFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
          'notifiable' => 'Illuminate\\Notifications\\Notifiable',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'customer',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Auth\\Models',
           'uses' => 
          array (
            'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
            'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
            'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
            'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'userfactory' => 'Database\\Factories\\UserFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
            'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
            'notifiable' => 'Illuminate\\Notifications\\Notifiable',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '053fd545afce7d9d83a966c33a59cbaf' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Auth\\Models',
         'uses' => 
        array (
          'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
          'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
          'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'userfactory' => 'Database\\Factories\\UserFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
          'notifiable' => 'Illuminate\\Notifications\\Notifiable',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'merchantUsers',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Auth\\Models',
           'uses' => 
          array (
            'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
            'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
            'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
            'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'userfactory' => 'Database\\Factories\\UserFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
            'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
            'notifiable' => 'Illuminate\\Notifications\\Notifiable',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '633eebf360acb71a8b516312c01023ec' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Auth\\Models',
         'uses' => 
        array (
          'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
          'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
          'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'userfactory' => 'Database\\Factories\\UserFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
          'notifiable' => 'Illuminate\\Notifications\\Notifiable',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'inboxNotifications',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Auth\\Models',
           'uses' => 
          array (
            'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
            'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
            'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
            'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'userfactory' => 'Database\\Factories\\UserFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
            'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
            'notifiable' => 'Illuminate\\Notifications\\Notifiable',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'd3ba18ec65834555311a664f929c8c03' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Auth\\Models',
         'uses' => 
        array (
          'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
          'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
          'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'userfactory' => 'Database\\Factories\\UserFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
          'notifiable' => 'Illuminate\\Notifications\\Notifiable',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'hasVerifiedEmail',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Auth\\Models',
           'uses' => 
          array (
            'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
            'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
            'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
            'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'userfactory' => 'Database\\Factories\\UserFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
            'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
            'notifiable' => 'Illuminate\\Notifications\\Notifiable',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '795e73bf720c4870c6dd7d32768e9e49' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Auth\\Models',
         'uses' => 
        array (
          'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
          'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
          'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'userfactory' => 'Database\\Factories\\UserFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
          'notifiable' => 'Illuminate\\Notifications\\Notifiable',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
        ),
         'className' => 'App\\Domain\\Auth\\Models\\User',
         'functionName' => 'sendPasswordResetNotification',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Auth\\Models',
           'uses' => 
          array (
            'userrole' => 'App\\Domain\\Auth\\Enums\\UserRole',
            'userstatus' => 'App\\Domain\\Auth\\Enums\\UserStatus',
            'resetpasswordtokennotification' => 'App\\Domain\\Auth\\Notifications\\ResetPasswordTokenNotification',
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
            'notification' => 'App\\Domain\\Notifications\\Models\\Notification',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'userfactory' => 'Database\\Factories\\UserFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
            'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
            'notifiable' => 'Illuminate\\Notifications\\Notifiable',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'hasapitokens' => 'Laravel\\Sanctum\\HasApiTokens',
          ),
           'className' => 'App\\Domain\\Auth\\Models\\User',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
    ),
    1 => 
    array (
      '/home/miguelsapalo/payparcel/backend/app/Domain/Auth/Models/User.php' => 'c856ffbb3cfa0beeb936891f2c030a6fab2cbb99a2af60bd02d598a23e90b06d',
      '/home/miguelsapalo/payparcel/backend/vendor/composer/../laravel/sanctum/src/HasApiTokens.php' => '7400600b832dc377ac5f51d051a917775f6efc0d2176a1de7bd7826499ae6509',
      '/home/miguelsapalo/payparcel/backend/vendor/composer/../laravel/framework/src/Illuminate/Database/Eloquent/Factories/HasFactory.php' => 'b6cb2b164e90168e80963a5549541f5f3188a3ec8cfd368bf3611bd94fbd46a7',
      '/home/miguelsapalo/payparcel/backend/app/Domain/Shared/Concerns/HasUuid.php' => '7de6ae6967d5e5e11a64489b7dc8846ceec5b7d5348efa331a5d45475b24aaeb',
      '/home/miguelsapalo/payparcel/backend/vendor/composer/../laravel/framework/src/Illuminate/Notifications/Notifiable.php' => '573fa9bb96fa392434450c9cd9deb8d4e40a5bb93c140a648267b48dfa0433ac',
      '/home/miguelsapalo/payparcel/backend/vendor/composer/../laravel/framework/src/Illuminate/Notifications/HasDatabaseNotifications.php' => 'a7a163aa1f98a0ae4cd2135905b6852e29a850beb4296aa72c44c37d22832135',
      '/home/miguelsapalo/payparcel/backend/vendor/composer/../laravel/framework/src/Illuminate/Notifications/RoutesNotifications.php' => '82891713db67f6df9ea3b400c9905d26da7834b51d26f53dd3bdb1d7f6a78497',
      '/home/miguelsapalo/payparcel/backend/vendor/composer/../laravel/framework/src/Illuminate/Database/Eloquent/SoftDeletes.php' => '8b2e86482b44cad900e57bf26b0eb8153a3c32d42b3f7600c06976de305d113c',
    ),
  ),
));