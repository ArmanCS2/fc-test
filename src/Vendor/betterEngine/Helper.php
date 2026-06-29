<?php
/**
 * Created by PhpStorm.
 * User: Hamid
 * Date: 6/12/2016
 * Time: 11:07 AM
 */

namespace betterEngine;


class Helper
{
    //TODO check this function functionality ifeel it is not work correctly (Comment written by Hamid)
	public static function nrand($mean, $sd){
		$x = mt_rand() / mt_getrandmax();
		$y = mt_rand() / mt_getrandmax();

		$x = max($x, 1e-12);
		$y = max($y, 1e-12);

		return sqrt(-2 * log($x)) * cos(2 * pi() * $y) * $sd + $mean;
	}

	public static function boolRandWithChance($trueChance)
	{
		$trueChance = self::clamp((float)$trueChance, 0, 100);
		return mt_rand(1, 100) <= $trueChance;
	}



    public static function float_rand($min,$max) {
        return ($min + lcg_value() * (abs($max - $min)));
    }

    //mapping
    public static function toNewRange($value, $oldMin, $oldMax, $newMin, $newMax)
    {
        return ((($value - $oldMin) * ($newMax - $newMin)) / ($oldMax - $oldMin)) + $newMin;
    }

    /**
     * @param $current int|float|double
     * @param $min int|float|double
     * @param $max int|float|double
     * @return int|float|double
     */
    public static function clamp($current, $min, $max){
        return max($min,min($max,$current));
    }

    /**
     * @param $current int|float|double
     * @param $max int|float|double
     * @return int|float|double
     */
    public static function upperClamp($current, $max){
        return min($max, $current);
    }

    /**
     * @param $current int|float|double
     * @param $min int|float|double
     * @return int|float|double
     */
    public static function lowerClamp($current, $min){
        return max($min, $current);
    }


    /**
     * convert array to object recursively.
     * @param $array array
     * @return object
     */
    public static function toObject($array){
        foreach ($array as $key=>$value)
            if(is_array($value))
                $array[$key] = self::toObject($value);
        return (object)$array;
    }


}
