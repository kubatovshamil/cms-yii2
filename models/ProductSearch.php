<?php


namespace app\models;


use yii\data\ActiveDataProvider;
use Yii;

class ProductSearch extends PrintProducts
{
    public $id_collection;
    public $caption;
    public $id_my_collection;
    public $id_my_parent_collection;
    public $is18plus;
    public $exclude;
    public $discount;
    public $group_by;
    public $children;

    public function rules()
    {
        return [
            [['art', 'id_type', 'id_sex','is_main_page','visible','sort','id_my_collection','type_child','is18plus','id_product_pb','exclude','id_print','group_by','children'],'safe']
        ];
    }

    public function search($params,$page_size = 20,$is_admin=false)
    {
        $query = self::find()->select([
            self::tableName().'.id_print',
            self::tableName().'.id_product',
            self::tableName().'.art',
            self::tableName().'.id_type',
            self::tableName().'.id_sex',
            self::tableName().'.m_photo',
            self::tableName().'.price',
            self::tableName().'.old_price',
            self::tableName().'.visible',
            self::tableName().'.is_my_product',
            self::tableName().'.is_main_page',
            self::tableName().'.sort',
            self::tableName().'.ident',
            self::tableName().'.url',
            self::tableName().'.id_product_pb',
            Prints::tableName().'.id_my_collection',
            Prints::tableName().'.id_my_parent_collection',
            Prints::tableName().'.is_my_print',
            Prints::tableName().'.caption',
        ])
            ->leftJoin(Prints::tableName(),self::tableName().'.id_print='.Prints::tableName().'.id_print')->where([self::tableName().'.is_deleted'=>0])
            ->leftJoin(Collections::tableName(),Prints::tableName().'.id_my_collection='.Collections::tableName().'.id_collection');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $page_size,
            ],
        ]);

        $this->load($params);

        if(!$is_admin){
            $query->andFilterWhere([Collections::tableName().'.visible'=>'1']);
        }

        if($this->art){
            $query->andFilterWhere(['like', self::tableName().'.art',$this->art]);
        }

        if($this->is_main_page){
            $query->andFilterWhere([ self::tableName().'.is_main_page'=>$this->is_main_page]);
        }

        if($this->visible){
            $query->andFilterWhere([ self::tableName().'.visible'=>$this->visible]);
        }

        if($this->id_print){
            $query->andFilterWhere([ self::tableName().'.id_print'=>$this->id_print]);
        }

        if($this->exclude){
            $query->andFilterWhere(['not in',self::tableName().'.id_print',$this->exclude]);
        }

        if(!is_null($this->type_child)){
            $query->andFilterWhere([ self::tableName().'.type_child'=>$this->visible]);
        }

        if(!is_null($this->is18plus)){
            $query->andFilterWhere([ Prints::tableName().'.is18plus'=>$this->is18plus]);
        }

        if($this->children){
            $query->leftJoin(Types::tableName(),self::tableName().'.id_type='.Types::tableName().'.id_type');
            $query->andWhere(['IS NOT',Types::tableName().'.children_sizes', null]);
        }

        $id_sex = $this->id_sex ? $this->id_sex : '';

        $query->andFilterWhere([ self::tableName().'.id_type'=>$this->id_type]);
        $query->andFilterWhere([ self::tableName().'.id_sex'=>$id_sex]);
        $query->andFilterWhere([
            'OR',
            [Prints::tableName().'.id_my_collection'=>$this->id_my_collection],
            [Prints::tableName().'.id_my_parent_collection'=>$this->id_my_collection]
        ]);

        $sort = Yii::$app->request->get('sort','sort');

        if($this->group_by){
            $query->groupBy([$this->group_by]);
        }

        if($sort){
            $sort_arr = [
                'sort' => [self::tableName().'.sort'=>SORT_ASC],
                'new' => [Prints::tableName().'.date_bp'=>SORT_DESC],
                'hit' => [self::tableName().'.sort'=>SORT_ASC],
                'price' => [self::tableName().'.price'=>SORT_ASC],
            ];
            $order_by = isset($sort_arr[$sort]) ? $sort_arr[$sort] : $sort_arr['sort'];
            $query->orderBy($order_by);
        }else{
            $query->orderBy([
                self::tableName().'.sort'=>SORT_ASC
            ]);
        }

        return $dataProvider;
    }
}