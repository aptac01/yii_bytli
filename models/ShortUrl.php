<?php
namespace app\models;

use yii\db\ActiveRecord;

class ShortUrl extends ActiveRecord
{
    public static function tableName()
    {
        return 'short_url';
    }

    public function rules()
    {
        return [
            [['original_url', 'short_code'], 'required'],
            ['original_url', 'url'],
            ['short_code', 'string', 'max' => 8],
            ['qr_path', 'string', 'max' => 255],
        ];
    }
}


