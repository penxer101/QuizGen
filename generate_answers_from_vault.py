import mysql.connector
import requests
import json
import sys
from dotenv import load_dotenv
import os

load_dotenv()

API_KEY = os.getenv("OPENROUTER_API_KEY")
MODEL_NAME = "gpt-4o-mini"

def ask_model(prompt):
    url = "https://openrouter.ai/api/v1/chat/completions"

    headers = {
        "Authorization": f"Bearer {API_KEY}",
        "HTTP-Referer": "http://localhost",
        "X-Title": "Answer Generator",
        "Content-Type": "application/json"
    }

    body = {
        "model": MODEL_NAME,
        "messages": [
            {"role": "user", "content": prompt}
        ],
        "temperature": 0.0
    }

    response = requests.post(url, headers=headers, json=body)
    data = response.json()

    if "choices" not in data:
        raise Exception(str(data))

    return data["choices"][0]["message"]["content"].strip()


# ---------------------------
# 2. Read vault_id argument
# ---------------------------
if len(sys.argv) < 2:
    print(json.dumps({"error": "Usage: python generate_answers_from_vault.py <vault_id>"}))
    sys.exit(1)

vault_id = int(sys.argv[1])

# ---------------------------
# 3. Connect to database
# ---------------------------
try:
    conn = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="questgen",
        port=3306
    )
    cursor = conn.cursor(dictionary=True)
except mysql.connector.Error as err:
    print(json.dumps({"error": f"Database connection failed: {err}"}))
    sys.exit(1)

# ---------------------------
# 4. Fetch all questions
# ---------------------------
cursor.execute(
    "SELECT id, question_text, question_type, options FROM questions WHERE vault_id = %s",
    (vault_id,)
)
questions = cursor.fetchall()

if not questions:
    print(json.dumps({"error": "No questions found in this vault."}))
    sys.exit(1)

# ---------------------------
# 5. Generate answers with OpenRouter
# ---------------------------
generated = 0

for q in questions:
    qid = q["id"]
    question_text = q["question_text"]
    q_type = (q["question_type"] or "").upper()
    opts_raw = q["options"]

    # Format MCQ options
    formatted_options = ""
    if opts_raw:
        try:
            opts = json.loads(opts_raw)
            formatted_options = "\n".join([f"{k}. {v}" for k, v in opts.items()])
        except:
            formatted_options = opts_raw

    try:
        # ---------------------------
        # ESSAY RUBRIC
        # ---------------------------
        if q_type == "ESSAY":
            answer = """9–10: Excellent – clear, well-organized, insightful
7–8: Good – minor issues, ideas mostly developed
5–6: Satisfactory – basic understanding, limited depth
0–4: Needs Improvement – unclear, off-topic, or poorly developed"""

        # ---------------------------
        # PROBLEM SOLVING RUBRIC
        # ---------------------------
        elif q_type in ["PROBLEM SOLVING", "PROBLEMSOLVING"]:
            answer = """9–10: Excellent – correct, efficient, and well-explained
7–8: Good – minor errors but correct reasoning
5–6: Fair – partial understanding or incomplete steps
0–4: Poor – incorrect approach or missing solution"""

        # ---------------------------
        # AI-GENERATED ANSWERS
        # ---------------------------
        else:
            prompt = f"""
You are an expert answer key generator.

Determine the correct answer for the following question.

Return ONLY:
- For MCQ: the letter (A, B, C, or D)
- For TRUE/FALSE: TRUE or FALSE
- For IDENTIFICATION: a short 1–5 word answer
- For ENUMERATION: list items separated by commas

NO explanations.

Question Type: {q_type}
Question: {question_text}

Options:
{formatted_options or "None"}

Return only the final answer.
"""
            response_text = ask_model(prompt)
            answer = response_text.split("\n")[0].strip()

        # ---------------------------
        # Save answer / rubric
        # ---------------------------
        cursor.execute(
            "UPDATE questions SET correct_answer = %s WHERE id = %s",
            (answer, qid)
        )
        generated += 1

    except Exception as e:
        print(json.dumps({
            "warning": f"Failed to generate answer for question ID {qid}: {e}"
        }))
        continue

conn.commit()
cursor.close()
conn.close()

# ---------------------------
# 6. Output success
# ---------------------------
print(json.dumps({
    "success": True,
    "generated": generated,
    "vault_id": vault_id
}))
