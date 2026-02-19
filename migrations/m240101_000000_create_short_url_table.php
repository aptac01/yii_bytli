<?php
use yii\db\Migration;

class m240101_000000_create_short_url_table extends Migration
{
    public function up()
    {
        $this->createTable('short_url', [
            'id' => $this->primaryKey(),
            'original_url' => $this->string(2048)->notNull(),
            'short_code' => $this->string(8)->notNull()->unique(),
            'qr_path' => $this->string(255),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'hits' => $this->integer()->defaultValue(0),
            'ip_log' => $this->text(),
        ]);
    }

    public function down()
    {
        $this->dropTable('short_url');
    }
}

