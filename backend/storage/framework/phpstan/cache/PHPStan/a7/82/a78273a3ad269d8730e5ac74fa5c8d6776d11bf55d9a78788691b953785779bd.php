<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Actions/CreateOrder.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      'fe8d772120ed3d5ba1ed78a56960cedc' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'orderreferencegenerator' => 'App\\Domain\\Orders\\Services\\OrderReferenceGenerator',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'money' => 'App\\Domain\\Shared\\ValueObjects\\Money',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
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
      '627c0d87636f9549747f5cfd11462e01' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'orderreferencegenerator' => 'App\\Domain\\Orders\\Services\\OrderReferenceGenerator',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'money' => 'App\\Domain\\Shared\\ValueObjects\\Money',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
         'functionName' => '__construct',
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
      'a302e0ee2117a9f859b5a69348af28ba' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'orderreferencegenerator' => 'App\\Domain\\Orders\\Services\\OrderReferenceGenerator',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'money' => 'App\\Domain\\Shared\\ValueObjects\\Money',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
         'functionName' => 'handle',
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
      '70d850eb3ba846625cc1f2a927b1115c' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Orders\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchant' => 'App\\Domain\\Merchants\\Models\\Merchant',
          'createorderdata' => 'App\\Domain\\Orders\\DTOs\\CreateOrderData',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'order' => 'App\\Domain\\Orders\\Models\\Order',
          'orderreferencegenerator' => 'App\\Domain\\Orders\\Services\\OrderReferenceGenerator',
          'product' => 'App\\Domain\\Products\\Models\\Product',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'money' => 'App\\Domain\\Shared\\ValueObjects\\Money',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Orders\\Actions\\CreateOrder',
         'functionName' => 'resolveProducts',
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
    ),
    1 => 
    array (
      '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Actions/CreateOrder.php' => 'e1fd9578aebca93085505a762eb294c3ccd26a8cea78be6f4ceb0e8ccacab9b4',
    ),
  ),
));