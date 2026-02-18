<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ElementsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);


        $this->setTable('element');

        $this->setPrimaryKey('id');
        $this->setDisplayField('content');

        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('content')
            ->maxLength('content', 255)
            ->allowEmptyString('content');

        $validator
            ->integer('number')
            ->allowEmptyString('number');

        return $validator;
    }
}
