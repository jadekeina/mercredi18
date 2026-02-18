<?php

namespace App\Model\Table;

use Cake\ORM\Table;

class LabelsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('labels');

        $this->setPrimaryKey('id');
        $this->setDisplayField('tags');

        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('tags')
            ->maxLength('tags', 255)
            ->requirePresence('tags', 'create')
            ->notEmptyString('tags');

        return $validator;
    }
}
