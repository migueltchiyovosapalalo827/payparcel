<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Models/Order.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '51d4a22e34335fd9fbce48f9432161f3' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Models',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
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
      '33f7c46c783d97de2354109f0b3dfd5b' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Models/Order.php',
          1 => 'App\\Domain\\Orders\\Models\\Order',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      '0ba06781524f67af8954124456de73a9' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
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
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Models/Order.php',
          1 => 'App\\Domain\\Orders\\Models\\Order',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      '0b24b6e1177e6d0f6d08128e803bdbbd' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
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
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Models/Order.php',
          1 => 'App\\Domain\\Orders\\Models\\Order',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      'd2c4e3d0d273e3bd7b2d943f3ca12d3a' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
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
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Models/Order.php',
          1 => 'App\\Domain\\Orders\\Models\\Order',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      '2b8568fe76c516805d42b6b123b59074' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Shared\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Models/Order.php',
          1 => 'App\\Domain\\Orders\\Models\\Order',
          2 => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      'bfb2bf1068ecb18376de16237e134d87' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Shared\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Models/Order.php',
          1 => 'App\\Domain\\Orders\\Models\\Order',
          2 => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      'ca43286d5efc2974bf7cbac4b5dca2f1' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Shared\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'str' => 'Illuminate\\Support\\Str',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Models/Order.php',
          1 => 'App\\Domain\\Orders\\Models\\Order',
          2 => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      '2664d10cc54ea97a071d5b4bb41d6991' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Models',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
         'functionName' => 'casts',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Orders\\Models',
           'uses' => 
          array (
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
            'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'carbon' => 'Illuminate\\Support\\Carbon',
          ),
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
      '7d7b442f22e1a3080b7a766b5c7c5fe2' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Models',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
         'functionName' => 'newFactory',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Orders\\Models',
           'uses' => 
          array (
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
            'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'carbon' => 'Illuminate\\Support\\Carbon',
          ),
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
      '75335df69d852a2de1a5b55e4875983b' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Models',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
         'functionName' => 'customer',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Orders\\Models',
           'uses' => 
          array (
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
            'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'carbon' => 'Illuminate\\Support\\Carbon',
          ),
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
      'cc05d97a909ebbe827cede6388b1c78c' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Models',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
         'functionName' => 'merchant',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Orders\\Models',
           'uses' => 
          array (
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
            'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'carbon' => 'Illuminate\\Support\\Carbon',
          ),
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
      '2a69924be806017d15cfb69a6983b8b2' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Models',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
         'functionName' => 'items',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Orders\\Models',
           'uses' => 
          array (
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
            'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'carbon' => 'Illuminate\\Support\\Carbon',
          ),
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
      'a18911310c6297e0e22f372975d358b7' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Models',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
         'functionName' => 'installmentPlan',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Orders\\Models',
           'uses' => 
          array (
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
            'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'carbon' => 'Illuminate\\Support\\Carbon',
          ),
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
      '988264e72f60ce4e916dc1f4c46977e6' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Models',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
         'functionName' => 'payments',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Orders\\Models',
           'uses' => 
          array (
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
            'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'carbon' => 'Illuminate\\Support\\Carbon',
          ),
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
      '681731bac735eaedf977595f6d8519ac' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Models',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
          'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'className' => 'App\\Domain\\Orders\\Models\\Order',
         'functionName' => 'riskAssessments',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Orders\\Models',
           'uses' => 
          array (
            'customer' => 'App\\Domain\\Customers\\Models\\Customer',
            'installmentplan' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
            'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'riskassessment' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
            'hasuuid' => 'App\\Domain\\Shared\\Concerns\\HasUuid',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'collection' => 'Illuminate\\Database\\Eloquent\\Collection',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'hasone' => 'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
            'carbon' => 'Illuminate\\Support\\Carbon',
          ),
           'className' => 'App\\Domain\\Orders\\Models\\Order',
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
      '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Models/Order.php' => '42525fed391d56dc2df70b76a88f2cc0f6be27ba3dc8763278c3056199e0f792',
      '/home/miguelsapalo/payparcel/backend/vendor/composer/../laravel/framework/src/Illuminate/Database/Eloquent/Factories/HasFactory.php' => 'b6cb2b164e90168e80963a5549541f5f3188a3ec8cfd368bf3611bd94fbd46a7',
      '/home/miguelsapalo/payparcel/backend/app/Domain/Shared/Concerns/HasUuid.php' => '7de6ae6967d5e5e11a64489b7dc8846ceec5b7d5348efa331a5d45475b24aaeb',
    ),
  ),
));