<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ProductsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('products');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
        
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->notEmptyString('name', 'O nome é obrigatório.')
            ->maxLength('name', 150)
            ->decimal('price', null, 'Informe um preço válido.')
            ->greaterThanOrEqual('price', 0, 'O preço não pode ser negativo.')
            ->notEmptyString('price', 'O preço é obrigatório.')
            ->allowEmptyString('description');
    }
}
