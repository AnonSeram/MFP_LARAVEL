<?php

namespace App\Services;

class Dass21Scorer {
    public static $map = [
      'anxiety'=>[0,7,8,9,10,14,15,19,20], // use ranges instead
    ];
    public static function scoreFromItems($items) {
        // $items: array of ['question'=>QuestionModel,'answer'=>0..3]
        $totals = ['D'=>0,'K'=>0,'S'=>0];
        foreach($items as $it){
            $cat = $it['question']->category; // 'D'|'K'|'S'
            $totals[$cat] += intval($it['answer']);
        }
        // multiply by 2
        $scores = [
          'depression' => $totals['D'] * 2,
          'anxiety' => $totals['K'] * 2,
          'stress' => $totals['S'] * 2,
        ];
        // categorize
        $categories = [
          'depression' => self::categorize($scores['depression'],'depression'),
          'anxiety' => self::categorize($scores['anxiety'],'anxiety'),
          'stress' => self::categorize($scores['stress'],'stress'),
        ];
        return ['scores'=>$scores,'categories'=>$categories];
    }

    protected static function categorize($score,$type){
        if($type=='anxiety'){
          if($score<=7) return 'Normal';
          if($score<=9) return 'Ringan';
          if($score<=14) return 'Sedang';
          if($score<=19) return 'Berat';
          return 'Sangat Berat';
        }
        if($type=='stress'){
          if($score<=14) return 'Normal';
          if($score<=18) return 'Ringan';
          if($score<=25) return 'Sedang';
          if($score<=33) return 'Berat';
          return 'Sangat Berat';
        }
        if($type=='depression'){
          if($score<=9) return 'Normal';
          if($score<=13) return 'Ringan';
          if($score<=20) return 'Sedang';
          if($score<=27) return 'Berat';
          return 'Sangat Berat';
        }
    }
}
