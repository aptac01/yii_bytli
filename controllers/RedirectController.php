<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\ShortUrl;

class RedirectController extends Controller
{
    public function actionIndex($code)
    {
        $model = ShortUrl::find()->where(['short_code' => $code])->one();
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Ссылка не найдена');
        }

        // Логирование IP и увеличение счётчика
        $ip = Yii::$app->request->getUserIP();

        // Безопасное декодирование JSON: проверяем, что поле не null и является строкой
        if (is_string($model->ip_log) && !empty($model->ip_log)) {
            $log = json_decode($model->ip_log, true);
            // Проверяем, что декодирование прошло успешно и результат — массив
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($log)) {
                $log = [];
            }
        } else {
            // Если поле null или не строка — инициализируем пустой массив
            $log = [];
        }

        $log[] = [
            'ip' => $ip,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        $model->ip_log = json_encode($log);
        $model->hits++;
        $model->save();

        return $this->redirect($model->original_url, 301);
    }
}

