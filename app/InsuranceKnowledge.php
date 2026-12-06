<?php

namespace App;

final class InsuranceKnowledge
{
    private const STOP = '/^(?:а|в|во|и|или|у|с|со|к|на|за|для|от|по|не|мне|могу|можно|ли|вы|я|это|то|из|до|как|какие|какой|какую|какая|что|где|когда|бы|надо|нужно|если|об|о|про|меня|мой|моя|мою|подскажите|пожалуйста|объясните|расскажите|тема|тем[еуы]|ситуаци[ия]|страховании|значит|означает|понимать|понятие|простыми|словами|суть|шаги|предпринять|важн[оы]|действия|действовать|делать|помнить|есть)$/u';
    private const GENERIC = '/^(?:страхов|страхова|договор|полис|случа|программ|услови|лимит|рис|заявк|покрыти|провер|оформ|документ|выплат|денег|деньг|поряд|страх)/u';
    private array $categories;

    public function __construct(?string $path = null)
    {
        $data = json_decode(file_get_contents($path ?? resource_path('insurance-knowledge.json')), true, flags: JSON_THROW_ON_ERROR);
        $this->categories = array_column($data['categories'], null, 'id');
    }

    public function answer(string $question, array $context = []): array
    {
        $query = $this->normalize($question);
        if (preg_match('/^(привет|здравствуйте|приветствую|добрый (день|вечер)|доброе утро)$/u', $query)) {
            return $this->response('Здравствуйте! Спросите о страховых программах, выплатах, документах или о том, как создать учебную заявку.', $context);
        }
        if (preg_match('/^(спасибо( большое)?|большое спасибо|благодарю|благодарствую|спс)$/u', $query)) {
            return $this->response('Пожалуйста! Если хотите продолжить, задайте следующий вопрос о страховании.', $context);
        }
        if (preg_match('/(?:какую страховку|какой полис|подбери|подобрать|порекоменду|посовету|что выбрать|что застраховать)/u', $query)) {
            $advice = $this->recommend($query);
            if ($advice !== null) {
                return $this->response($advice, $context);
            }
        }

        $parts = preg_split('/[?;\n]+|[, ]+(?:и еще|а также|а что насчет|а также скажи)[ ]+| +и +/ui', str_replace('ё', 'е', $question), -1, PREG_SPLIT_NO_EMPTY);
        $results = [];
        foreach (array_slice($parts, 0, 5) as $part) {
            $match = $this->match($part, $context);
            if ($match === null && $results !== [] && preg_match('/^(?:\s*)(как|сколько|какие|что|где|когда)\b/ui', $part)) {
                $match = $this->match($part, array_keys($results));
            }
            if ($match !== null) {
                [$id, $facet] = $match;
                $results[$id] = isset($results[$id]) && $results[$id] !== $facet ? -1 : $facet;
            }
        }

        if ($results === []) {
            $match = $this->match($question, $context);
            if ($match !== null) {
                [$id, $facet] = $match;
                $results[$id] = $facet;
            }
        }

        if ($results === []) {
            if (preg_match('/выплат|отказ|документ|полис|страховк|покрыти|оформ|компенсац|цен|сколько|срок/u', $query)) {
                return $this->response('Уточните вид страхования и ситуацию. Например: «Какие документы нужны после ДТП?» или «Что делать, если отказали в выплате?». Покрытие, порядок и сроки зависят от конкретного договора.', $context);
            }
            return $this->response('В локальной базе не нашлось подходящего ответа. Попробуйте назвать вид страхования или описать событие. Я не могу проверить конкретный полис, рассчитать реальный тариф или подтвердить выплату.', $context);
        }

        $answers = [];
        $selected = array_slice($results, 0, 3, true);
        foreach ($selected as $id => $facet) {
            $category = $this->categories[$id];
            $entries = array_column($category['entries'], 'answer');
            $body = match ($facet) {
                1 => $entries[1].' '.$entries[2],
                2 => $entries[2].' '.$entries[1],
                default => implode(' ', $entries),
            };
            $answers[] = count($selected) > 1 ? $category['title']."\n".$body : $body;
        }

        return $this->response(implode("\n\n", $answers), array_keys($selected));
    }

    public function suggestions(array $context = []): array
    {
        $last = $this->categories[$context[0] ?? 0] ?? null;
        if (!$last) {
            return ['Чем отличаются ОСАГО и КАСКО?', 'Что делать при затоплении квартиры?', 'Как оформить заявку?'];
        }

        $related = $this->categories[$last['id']];
        foreach ($this->categories as $category) {
            if ($category['id'] !== $last['id'] && $category['group'] === $last['group']) {
                $related = $category;
                break;
            }
        }

        return [
            $last['entries'][1]['question'],
            $last['entries'][2]['question'],
            $related['entries'][0]['question'],
        ];
    }

    private function response(string $answer, array $context): array
    {
        return ['answer' => $answer, 'context' => $context, 'suggestions' => $this->suggestions($context)];
    }

    private function match(string $question, array $context): ?array
    {
        $query = $this->normalize($question);
        $facet = match (true) {
            preg_match('/исключен|ограничен|нюанс|особые услов|провери|обратить вниман|следует помнить/u', $query) === 1 => 2,
            preg_match('/как |куда |что делать|какие действ|порядок|с чего|оформ|получить|предпринять/u', $query) === 1 => 1,
            default => -1,
        };
        $tokens = $this->tokens($query);
        $best = null;
        $highest = 0;
        foreach ($this->categories as $id => $category) {
            foreach ($category['entries'] as $index => $entry) {
                foreach ([$entry['question'], ...$entry['alternatives']] as $variant) {
                    if ($query === $this->normalize($variant)) {
                        return [$id, $index];
                    }
                }
            }
            $score = 0;
            foreach ([$category['title'], ...$category['keywords']] as $keyword) {
                $phrase = $this->normalize($keyword);
                $keyTokens = $this->tokens($phrase);
                $length = count($keyTokens);
                if ($length === 0) {
                    continue;
                }
                $matched = 0.0;
                $specific = 0;
                foreach ($keyTokens as $key) {
                    $isGeneric = preg_match(self::GENERIC, $key) === 1;
                    foreach ($tokens as $token) {
                        if ($key === $token || (!$isGeneric && $this->near($key, $token))) {
                            $matched += $isGeneric ? 0.55 : 1.7;
                            $specific += (int) !$isGeneric;
                            break;
                        }
                    }
                }
                $exact = str_contains(' '.$query.' ', ' '.$phrase.' ');
                if (!$exact && ($specific === 0 || $matched < $length * 0.7)) {
                    continue;
                }
                $score = max($score, $matched + ($exact ? 2 + $length * 1.6 : 0) - ($length > count($tokens) ? 0.5 : 0));
            }
            if ($score > $highest) {
                $best = $id;
                $highest = $score;
            }
        }

        if ($best !== null && $highest >= 1.65) {
            return [$best, $facet];
        }
        if (count($context) === 1 && isset($this->categories[$context[0]])
            && preg_match('/^(?:а |и )?(?:какие (?:документы|ограничения|условия)|что (?:делать|дальше|проверить)|как (?:это|его|ее|их|оформить|проверить)|куда (?:обращаться|обратиться)|а дальше)/u', $query)) {
            return [$context[0], $facet === -1 ? 1 : $facet];
        }

        return null;
    }

    private function normalize(string $text): string
    {
        $text = str_replace('ё', 'е', mb_strtolower($text));
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text);
        return trim(strtr($text, [
            'автогражданка' => 'осаго', 'осага' => 'осаго', 'осгао' => 'осаго', 'каско' => 'каско',
            'каскоo' => 'каско', 'каксo' => 'каско', 'каскоа' => 'каско', 'франшыза' => 'франшиза',
            'фрашниза' => 'франшиза', 'европротакол' => 'европротокол', 'выплота' => 'выплата',
            'машину' => 'автомобиль', 'туристический полис' => 'полис путешественника',
        ]));
    }

    private function tokens(string $text): array
    {
        $tokens = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        $stems = [];
        foreach ($tokens as $token) {
            if (preg_match(self::STOP, $token)) {
                continue;
            }
            $stem = mb_strlen($token) > 4
                ? preg_replace('/(?:иями|ями|ами|ого|ему|ому|ыми|ими|ение|ений|ению|ениях|ов|ев|ая|яя|ое|ее|ый|ий|ой|ые|ие|ам|ям|ах|ях|ом|ем|ую|юю|а|я|у|ю|ы|и|е|о|ь)$/u', '', $token)
                : $token;
            $stems[] = mb_strlen($stem) < 3 ? $token : $stem;
        }

        return array_values(array_unique($stems));
    }

    private function near(string $left, string $right): bool
    {
        if (mb_strlen($left) < 5 || abs(mb_strlen($left) - mb_strlen($right)) > 1) {
            return false;
        }
        static $ascii = [];
        foreach ([$left, $right] as $word) {
            if (!isset($ascii[$word])) {
                $ascii[$word] = strtr($word, array_combine(mb_str_split('абвгдежзийклмнопрстуфхцчшщъыьэюя'), str_split('abcdefghijklmnopqrstuvwxyzABCDEF')));
            }
        }

        return levenshtein($ascii[$left], $ascii[$right]) <= 1;
    }

    private function recommend(string $query): ?string
    {
        $programs = [
            '/авто|машин|каско|осаго|дтп/u' => '«Автомобиль» подойдёт для учебного расчёта защиты машины. Для реальной покупки различайте ОСАГО для ответственности и КАСКО для автомобиля.',
            '/здоров|медиц|жизн|травм|лечен/u' => '«Здоровье» подойдёт для учебного расчёта. При сравнении реальных продуктов уточните, нужна ли организация медицинской помощи или денежная выплата при установленном событии.',
            '/квартир|жиль|недвиж|дом|имуществ/u' => '«Имущество» подойдёт для учебного расчёта. Для реального договора уточните, что хотите защитить: конструктив, отделку, вещи или ответственность перед соседями.',
            '/поезд|путеш|турис|багаж|границ|отпуск/u' => '«Путешествия» подойдёт для учебного расчёта. В реальном полисе проверьте территорию, даты, медицинскую помощь и условия для активного отдыха.',
            '/бизнес|предприяти|склад|компани/u' => 'Для бизнеса рассмотрите защиту имущества, ответственности или перерыва в деятельности. В InsureAI нет учебного калькулятора для бизнеса.',
        ];
        $answers = [];
        foreach ($programs as $pattern => $answer) {
            if (preg_match($pattern, $query)) {
                $answers[] = $answer;
            }
        }
        if ($answers !== []) {
            return implode("\n\n", $answers);
        }

        return 'Что хотите защитить: автомобиль, здоровье, квартиру и вещи или поездку? Если речь о бизнесе, уточните, что важнее: имущество, ответственность или простой.';
    }
}

