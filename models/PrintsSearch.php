<?php


namespace app\models;
use app\components\PrintBarApi;

class PrintsSearch extends Prints
{

    public function rules()
    {
        return [
            [['id_collection','id_type','id_sex','art'],'safe']
        ];
    }

    public function searchPB($request,$page=1,$per_page=50)
    {
        $api = new PrintBarApi();
        return $api->request('getCatalog',[
            'id_collection' => !empty($request['id_collection']) ? $request['id_collection'] : '',
            'id_product' => !empty($request['id_product']) ? $request['id_product'] : '',
            'id_type' => !empty($request['id_type']) ? $request['id_type'] : '',
            'id_sex' => !empty($request['id_sex']) ? $request['id_sex'] : '',
            'sort' => !empty($request['sort']) ? $request['sort'] : 'hit',
            'art' => !empty($request['art']) ? $request['art'] : '',
            'page' => $page,
            'per-page' => $per_page
        ])->get();
    }
}