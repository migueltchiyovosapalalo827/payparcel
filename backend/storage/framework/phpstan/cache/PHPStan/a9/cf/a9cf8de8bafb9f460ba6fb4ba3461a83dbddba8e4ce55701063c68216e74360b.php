<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/FailPayment.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      'c2fb3504f0020d71d9bb721f096d62d3' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
          'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'paymentfailed' => 'App\\Domain\\Payments\\Events\\PaymentFailed',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\FailPayment',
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
      '28b76908dfad3a8f0fed177fc292d437' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
          'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'paymentfailed' => 'App\\Domain\\Payments\\Events\\PaymentFailed',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\FailPayment',
         'functionName' => '__construct',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
            'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
            'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
            'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
            'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'paymentfailed' => 'App\\Domain\\Payments\\Events\\PaymentFailed',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
            'db' => 'Illuminate\\Support\\Facades\\DB',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\FailPayment',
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
      '80d54029e7ff82d636f1600510d2f304' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
          'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'paymentfailed' => 'App\\Domain\\Payments\\Events\\PaymentFailed',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\FailPayment',
         'functionName' => 'handle',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
            'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
            'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
            'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
            'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'paymentfailed' => 'App\\Domain\\Payments\\Events\\PaymentFailed',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
            'db' => 'Illuminate\\Support\\Facades\\DB',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\FailPayment',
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
      '/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/FailPayment.php' => 'c973cab38abd3e8e4d39a1b23461a33c1d4bb27e11ba5771fa30c5d60fe40105',
    ),
  ),
));