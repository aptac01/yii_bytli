<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\ShortUrl;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class SiteController extends Controller
{
    public function actionIndex()
    {
        $model = new \app\models\ShortUrl();
        return $this->render('index', [
            'model' => $model
        ]);
    }

    public function actionGenerate()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $url = Yii::$app->request->post('url');
        if (empty($url)) {
            return ['error' => 'URL не указан'];
        }

        // 1. Валидация URL
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return ['error' => 'Некорректный URL'];
        }

        // 2. Проверка доступности (HEAD-запрос)
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 400) {
            return ['error' => 'Данный URL не доступен'];
        }

        // 3. Генерация короткого кода
        $shortCode = $this->generateShortCode();

        // 4. Сохранение в БД
        $model = new ShortUrl();
        $model->original_url = $url;
        $model->short_code = $shortCode;

        // 5. Генерация QR
        $qrCode = QrCode::create($this->getShortUrl($shortCode));
        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $qrPath = Yii::getAlias('@webroot') . '/qr/' . $shortCode . '.png';
        file_put_contents($qrPath, $result->getString());

        $model->qr_path = '/qr/' . $shortCode . '.png';

        if (!$model->save()) {
            return ['error' => 'Ошибка сохранения в БД'];
        }

        return [
            'success' => true,
            'shortUrl' => $this->getShortUrl($shortCode),
            'qrUrl' => Yii::$app->request->getHostInfo() . $model->qr_path
        ];
    }

    private function generateShortCode($length = 6)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        // Проверка на уникальность
        if (ShortUrl::find()->where(['short_code' => $code])->exists()) {
            return $this->generateShortCode($length);
        }
        return $code;
    }

    private function getShortUrl($code)
    {
        return Yii::$app->request->getHostInfo() . '/r/' . $code;
    }
}

