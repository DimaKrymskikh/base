<?php

namespace Base\Services\Validation;

use Base\Utils\Str;

final class ValidationService
{
    /**
     * Проверяет, что величина $field удовлетворяет правилам $options.
     * Возвращает массив сообщений об ошибках.
     * Если ошибки не обнаружены, возвращается пустой массив.
     * 
     * @param string $field Величина, которую нужно проверить.
     * @param string $options Правила проверки, разделённые символом |. У правил могут быть параметры. Правило и параметры разделяются символом :. Параметры записываются через запятую.
     * @param array $messages Ассоциативный массив сообщений об ошибках. Ключ - имя правила, значение - сообщение об ошибке.
     * @return array Простой массив сообщений об ошибках.
     */
    public function validate(string $field, string $options, array $messages): array
    {
        $rules = Str::split($options, '|');
        
        $errors = [];
        
        array_map(function ($rule) use (&$errors, $field, $messages) {
            $params = [];
            if (mb_strpos($rule, ':')) {
                [$ruleName, $paramStr] = Str::split($rule, ':');
                $params = Str::split($paramStr, ',');
            } else {
                $ruleName = $rule;
            }
            
            if(!isset($messages[$ruleName])) {
                throw new \LogicException("Для правила $ruleName не задано сообщение");
            }
            
            $className = $this->getClassName($ruleName);
            
            $pass = $className::check($field, ...$params);
            if (!$pass) {
                $errors[] = sprintf($messages[$ruleName], $field, ...$params);
            }
        }, $rules);
        
        return $errors;
    }
    
    /**
     * Для правила $ruleName возвращает класс валидации.
     * 
     * @param string $ruleName
     * @return string
     * @throws \LogicException
     */
    private function getClassName(string $ruleName): string
    {
        $className = '\Base\Services\Validation\Rules\\'.$ruleName.'Rule';
        if(!wrapper_class_exists($className)) {
            throw new \LogicException("Задано не существующее правило $ruleName");
        }
        
        return $className;
    }
}
