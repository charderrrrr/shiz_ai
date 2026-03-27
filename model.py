from transformers import AutoTokenizer, AutoModelForCausalLM
import torch
import time

import warnings
warnings.filterwarnings('ignore')

class FastShiz:
    def __init__(self, model_name="models--ai-forever--rugpt3medium_based_on_gpt2/snapshots/d7fd75dc7644c87ee6b147040464a9b950715bdc/"):
        self.tokenizer = AutoTokenizer.from_pretrained(model_name)
        self.model = AutoModelForCausalLM.from_pretrained(
            model_name,
            torch_dtype=torch.float32,
            low_cpu_mem_usage=True,
            use_cache=True,
        )

        if self.tokenizer.pad_token is None:
            self.tokenizer.pad_token = self.tokenizer.eos_token

        self.model.eval()

        self.cache = {}
        self.cache_size = 10


    def quick_answer(self, question):
        cache_key = question.lower().strip()
        if cache_key in self.cache:
            return self.cache[cache_key]

        prompt = self._create_prompt(question)


        inputs = self.tokenizer(
            prompt,
            return_tensors="pt",
            truncation=True,
            max_length=64
        )


        with torch.no_grad():
            outputs = self.model.generate(
                **inputs,
                max_new_tokens=30,
                temperature=0.5,
                do_sample=True,
                top_p=0.8,
                repetition_penalty=2.0,
                no_repeat_ngram_size=2,
                num_beams=1,
                pad_token_id=self.tokenizer.pad_token_id,
                eos_token_id=self.tokenizer.eos_token_id,
                use_cache=True,
                early_stopping=True,
            )

        answer = self.tokenizer.decode(outputs[0], skip_special_tokens=True)
        answer = self._clean_answer(answer, prompt)

        if len(self.cache) >= self.cache_size:
            oldest = next(iter(self.cache))
            del self.cache[oldest]
        self.cache[cache_key] = answer

        return answer

    def _create_prompt(self, question):
        q = question.lower().strip()

        if q.startswith(('что такое', 'кто такой')):
            return f"{question}: это"
        elif q.startswith(('как', 'каким образом')):
            return f"Как {question[4:]}: нужно"
        elif 'рецепт' in q or 'приготовить' in q:
            return f"Рецепт {question}: ингредиенты:"
        elif q.startswith(('почему', 'зачем')):
            return f"{question} потому что"
        elif q in ['привет', 'здравствуй', 'хай']:
            return "Привет! Чем помочь?"
        elif q in ['как дела', 'как ты']:
            return "Отлично! А у вас?"
        else:
            return f"Q: {question}\nA:"

    def _clean_answer(self, answer, prompt):
        if answer.startswith(prompt):
            answer = answer[len(prompt):].strip()

        sentences = answer.split('.')
        unique_sentences = []
        seen = set()

        for sent in sentences:
            sent = sent.strip()
            if sent and sent not in seen and len(sent) > 3:
                words = sent.split()
                if len(set(words)) > len(words) * 0.5:
                    unique_sentences.append(sent)
                    seen.add(sent)

        if unique_sentences:
            answer = '. '.join(unique_sentences[:2])
        else:

            answer = answer[:50]

        if answer and not answer.endswith(('.', '!', '?')):
            answer += '.'

        return answer

