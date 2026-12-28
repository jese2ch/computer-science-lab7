# Лабораторная работа №7. Робот в лабиринте

**Мороков Роман · ИТД-21 · №14 · Вариант 2**

[Отчёт и результаты](report.md) · [Блок-схема](flow.png) · [Исходник Graphviz](flow.dot)

Для запуска нужен PHP 8.x CLI. Выполните в каталоге с файлами работы

```sh
php -v
php -l robot.php
php robot.php
php robot.php variant-2.txt
php maze.php
php tests.php
```

Без аргументов робот проходит карту A. Вместо variant-2.txt можно указать свой текстовый файл с картой. В каждой строке допускаются только #, точка, S и G. Ошибка ввода завершает программу с кодом 1.

Файл tests.php запускает контроллер и готовый BFS на общих картах, варианте 2 и развилке, проверяет некорректный ввод и печатает OK при успехе.

Контроллер основан на [starter.php](https://github.com/vasilevIT/computer-science/blob/main/lab7/starter.php). [maze.php](https://github.com/vasilevIT/computer-science/blob/main/lab7/maze.php) — эталон преподавателя. Для обновления изображения после правки схемы выполните `dot -Tpng -Gdpi=155 flow.dot -o flow.png`.
