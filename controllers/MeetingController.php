<?php

namespace app\controllers;

use app\models\Meeting;
use yii\data\Pagination;
use yii\web\Controller;

class MeetingController extends Controller
{
    public function actionMeetings()
    {
        $query = Meeting::find();

        $pagination = new Pagination([
            'defaultPageSize' => 5,
            'totalCount' => $query->count(),
        ]);

        $meetings = $query->orderBy('date DESC')
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        $context = [
            'meetings' => $meetings,
            'pagination' => $pagination,
        ];
        return $this->render('meetings', $context);
    }

    public function actionMeeting($id){
        $meeting = Meeting::findOne($id);
        $context = [
            'meeting' => $meeting
        ];
        return $this->render('meeting', $context);
    }
}