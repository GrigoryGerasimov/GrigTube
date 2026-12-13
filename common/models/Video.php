<?php

namespace common\models;

use Yii;
use yii\helpers\FileHelper;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use common\models\enums\VideoStatusEnum;
use common\models\enums\VideoExtEnum;
use yii\imagine\Image;
use Imagine\Image\Box;

/**
 * This is the model class for table "video".
 *
 * @property string $video_id
 * @property string $title
 * @property string|null $description
 * @property string|null $tags
 * @property int|null $status
 * @property int|null $has_thumbnail
 * @property string|null $video_name
 * @property int|null $created_at
 * @property int|null $modified_at
 * @property int|null $created_by
 *
 * @property User $createdBy
 */
class Video extends \yii\db\ActiveRecord
{
    public $video;
    
    public $thumbnail;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'video';
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => 'modified_at'
            ],
            [
                'class' => BlameableBehavior::class,
                'updatedByAttribute' => false
            ]
        ];
        
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'tags', 'status', 'has_thumbnail', 'video_name', 'created_at', 'modified_at', 'created_by'], 'default', 'value' => null],
            [['video_id', 'title'], 'required'],
            [['description'], 'string'],
            [['status', 'has_thumbnail', 'created_at', 'modified_at', 'created_by'], 'integer'],
            [['thumbnail'], 'image', 'minWidth' => 1000],
            [['has_thumbnail'], 'default', 'value' => 0],
            [['status'], 'default', 'value' => VideoStatusEnum::UNLISTED->value],
            [['video'], 'file', 'extensions' => [VideoExtEnum::MP4->value]],
            [['video_id'], 'string', 'max' => 16],
            [['title', 'tags', 'video_name'], 'string', 'max' => 512],
            [['video_id'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'video_id' => 'Video ID',
            'title' => 'Title',
            'description' => 'Description',
            'tags' => 'Tags',
            'status' => 'Status',
            'thumbnail' => 'Thumbnail',
            'has_thumbnail' => 'Has Thumbnail',
            'video_name' => 'Video Name',
            'created_at' => 'Created At',
            'modified_at' => 'Modified At',
            'created_by' => 'Created By',
        ];
    }
    
    public function getStatusLabels()
    {
        return VideoStatusEnum::getVideoStatuses();
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery|\common\models\query\UserQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\query\VideoQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\VideoQuery(get_called_class());
    }
    
    public function save($runValidation = true, $attributeNames = null)
    {
        $isInsert = $this->isNewRecord;
        if ($isInsert) {
            $this->video_id = Yii::$app->security->generateRandomString(15);
            $this->title = $this->video->name;
            $this->video_name = $this->video->name;
        }
        if ($this->thumbnail) {
            $this->has_thumbnail = 1;
        }
        $saved = parent::save($runValidation, $attributeNames);
        if (!$saved) {
            return false;
        }
        if ($isInsert) {
            $videoPath = $this->getVideoPath();
            $fileDirectory = dirname($videoPath);
            if (!is_dir($fileDirectory)) {
                FileHelper::createDirectory($fileDirectory, 0775, true);
            }
            $this->video->saveAs($videoPath);
        }
        if ($this->thumbnail) {
            $thumbnailPath = $this->getThumbnailPath();
            $thumbnailDirectory = dirname($thumbnailPath);
            if (!is_dir($thumbnailDirectory)) {
                FileHelper::createDirectory($thumbnailDirectory, 0775, true);
            }
            $this->thumbnail->saveAs($thumbnailPath);
            Image::getImagine()->open($thumbnailPath)->thumbnail(new Box(1280, 1280))->save();
        }
        return true;
    }
    
    public function getVideoPath()
    {
        return Yii::getAlias('@frontend/web/storage/videos/' . $this->video_id . '.' . VideoExtEnum::MP4->value);
    }
    
    public function getThumbnailPath()
    {
        return Yii::getAlias('@frontend/web/storage/thumbs/' . $this->video_id . '.' . VideoExtEnum::JPG->value);
    }
    
    public function getVideoLink()
    {
        return Yii::$app->params['frontendUrl'] . 'storage/videos/' . $this->video_id . '.' . VideoExtEnum::MP4->value;
    }

    public function getThumbnailLink()
    {
        return $this->has_thumbnail ? Yii::$app->params['frontendUrl'] . 'storage/thumbs/' . $this->video_id . '.' . VideoExtEnum::JPG->value : $this->getVideoLink();
    }
}
