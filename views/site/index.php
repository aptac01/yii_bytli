<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View*/
$this->title = 'Сервис коротких ссылок';
?>

<div class="site-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-6">
            <?php $form = ActiveForm::begin([
                'id' => 'url-form',
                'options' => ['class' => 'd-flex align-items-center'],
            ]); ?>

            <div class="flex-grow-1 me-2">
                <?= $form->field($model, 'original_url')->textInput([
                    'placeholder' => 'Введите URL...',
                    'id' => 'url-input',
                    'class' => 'form-control'
                ])->label(false) ?>
            </div>

            <button type="button" id="generate-btn" class="btn btn-primary">
                ОК
            </button>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <div id="result" class="mt-3" style="display: none;">
        <div id="error-message" class="alert alert-danger" style="display: none;"></div>
        <div id="success-content" style="display: none;">
            <p><strong>Короткая ссылка:</strong> <span id="short-url"></span></p>
            <img id="qr-code" alt="QR-код" class="img-fluid" style="max-width: 200px;" />
        </div>
    </div>
</div>

<?php
$this->registerJs("
$(function() {
    $('#generate-btn').click(function() {
        var url = $('#url-input').val();
        $.ajax({
            url: '/site/generate',
            type: 'POST',
            data: {url: url},
            success: function(response) {
                $('#result').show();
                if (response.error) {
                    $('#error-message').text(response.error).show();
                    $('#success-content').hide();
                } else {
                    $('#error-message').hide();
                    $('#success-content').show();
                    $('#short-url').text(response.shortUrl);
                    $('#qr-code').attr('src', response.qrUrl);
                }
            },
            error: function() {
                $('#error-message').text('Произошла ошибка').show();
                $('#success-content').hide();
            }
        });
    });
    
    $('#url-input').on('keydown', function(e) {
        if (e.which === 13) { // Код клавиши Enter
            e.preventDefault();
            $('#generate-btn').trigger('click');
        }
    });
});
");
?>

