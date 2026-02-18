<?php

namespace App\Controller;

class LabelsController extends AppController
{
    public function index()
    {
        $labels = $this->Labels->find()->orderBy(['id' => 'DESC'])->all();
        $this->set(compact('labels'));
    }

    public function ajout()
    {
        $label = $this->Labels->newEmptyEntity();

        if ($this->request->is('post')) {
            $label = $this->Labels->patchEntity($label, $this->request->getData());

            if ($this->Labels->save($label)) {
                $this->Flash->success('Label ajouté.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('Erreur : label non ajouté.');
        }

        $this->set(compact('label'));
    }

    public function suppression($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $label = $this->Labels->get((int)$id);

        if ($this->Labels->delete($label)) {
            $this->Flash->success('Label supprimé.');
        } else {
            $this->Flash->error('Erreur : suppression impossible.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
