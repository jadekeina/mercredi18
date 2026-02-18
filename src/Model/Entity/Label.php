<?php

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Label extends Entity
{
    protected array $_accessible = [
        '*' => true,
        'id' => false,
    ];
}
