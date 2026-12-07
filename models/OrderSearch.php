<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Orders;

/**
 * OrderSearch represents the model behind the search form of `app\models\Orders`.
 */
class OrderSearch extends Orders
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_order', 'status', 'is_deleted'], 'integer'],
            [['number', 'phone', 'email', 'name', 'delivery', 'comment', 'address', 'address_detail', 'payment_link', 'created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['delivery_cost', 'total_sum'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Orders::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query->orderBy(['created_at'=>SORT_DESC]),
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_order' => $this->id_order,
            'status' => $this->status,
            'delivery_cost' => $this->delivery_cost,
            'total_sum' => $this->total_sum,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
            'is_deleted' => $this->is_deleted,
        ]);

        $query->andFilterWhere(['like', 'number', $this->number])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'delivery', $this->delivery])
            ->andFilterWhere(['like', 'comment', $this->comment])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'address_detail', $this->address_detail])
            ->andFilterWhere(['like', 'payment_link', $this->payment_link]);

        return $dataProvider;
    }
}
