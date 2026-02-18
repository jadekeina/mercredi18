<?php

namespace App\Controller;

class ElementsController extends AppController
{
    public function index()
    {
        $elements = $this->Elements->find()->orderBy(['id' => 'DESC'])->all();
        $this->set(compact('elements'));
    }

    public function profil($id = null)
    {
        $element = $this->Elements->get((int)$id);
        $this->set(compact('element'));
    }
}
