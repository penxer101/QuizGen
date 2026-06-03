import sys
import os
import json
import re
import mysql.connector
import requests
from docx import Document
import PyPDF2
from dotenv import load_dotenv
import os

load_dotenv()

API_KEY = os.getenv("OPENROUTER_API_KEY")
MODEL_NAME = "gpt-4o-mini"

def ask_model(prompt):
    url = "https://openrouter.ai/api/v1/chat/completions"
    headers = {
        "Authorization": f"Bearer {API_KEY}",
        "Content-Type": "application/json",
        "HTTP-Referer": "http://localhost",
        "X-Title": "QuizGen System"
    }
    body = {
        "model": MODEL_NAME,
        "messages": [{"role": "user", "content": prompt}],
        "temperature": 0.6
    }

    try:
        r = requests.post(url, headers=headers, json=body, timeout=120)
        data = r.json()
        if "choices" not in data:
            raise Exception(data)
        return data["choices"][0]["message"]["content"].strip()
    except Exception as e:
        print(json.dumps({"error": f"AI generation failed: {e}"}))
        sys.exit(1)

# =========================================================
# 2. Validate CLI Arguments
# =========================================================
if len(sys.argv) != 7:
    print(json.dumps({
        "error": "Usage: python generate_question.py <vault_id> <module_id> <num_qs> <q_type> <difficulty> <set>"
    }))
    sys.exit(1)

vault_id = int(sys.argv[1])
module_id = int(sys.argv[2])
num_qs = int(sys.argv[3])
q_type = sys.argv[4].lower()
difficulty = sys.argv[5].lower()
exam_set = sys.argv[6].upper()

if exam_set not in ["SINGLE", "A", "B"]:
    print(json.dumps({"error": "Invalid exam set"}))
    sys.exit(1)

# =========================================================
# 3. Database Connection
# =========================================================
try:
    conn = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="questgen",
        port=3306
    )
except mysql.connector.Error as err:
    print(json.dumps({"error": f"DB connection failed: {err}"}))
    sys.exit(1)

cursor = conn.cursor(dictionary=True)

# =========================================================
# 4. Fetch Vault & Module
# =========================================================
cursor.execute("SELECT subject_name FROM vaults WHERE id=%s", (vault_id,))
vault = cursor.fetchone()

cursor.execute("SELECT learning_objectives, filepath FROM modules WHERE id=%s", (module_id,))
module = cursor.fetchone()

if not vault or not module:
    print(json.dumps({"error": "Vault or module not found"}))
    sys.exit(1)

learning_objectives = (module.get("learning_objectives") or "").strip()
filepath = (module.get("filepath") or "").strip()

if not filepath:
    print(json.dumps({"error": "Module has no file"}))
    sys.exit(1)

# =========================================================
# 5. Extract Module Content
# =========================================================
def extract_pdf(path):
    text = []
    with open(path, "rb") as f:
        reader = PyPDF2.PdfReader(f)
        for page in reader.pages:
            t = page.extract_text()
            if t:
                text.append(t)
    return "\n".join(text)

def extract_docx(path):
    doc = Document(path)
    return "\n".join(p.text for p in doc.paragraphs if p.text.strip())

full_path = os.path.join(os.getcwd(), filepath)
if not os.path.exists(full_path):
    print(json.dumps({"error": "File not found"}))
    sys.exit(1)

if full_path.lower().endswith(".pdf"):
    module_text = extract_pdf(full_path)
elif full_path.lower().endswith(".docx"):
    module_text = extract_docx(full_path)
else:
    print(json.dumps({"error": "Unsupported file type"}))
    sys.exit(1)

if len(module_text.strip()) < 50:
    print(json.dumps({"error": "Module content too short"}))
    sys.exit(1)

# =========================================================
# 6. Prompt Builder
# =========================================================
prompt = f"""
You are an expert educational content creator and your goal is: Generate exactly {num_qs} quiz question(s) of type "{q_type.upper()}" with a difficulty level of "{difficulty}" and Exam Version: {exam_set}
Base all questions only MODULE CONTENT:{module_text[:12000]}

use the learning Objectives as a guide only:
{learning_objectives if learning_objectives else "None"}

RULES:
- If Set A and Set B, questions MUST be different
- Do NOT number questions
- Do NOT explain
- Use plain text only

🧠 IMPORTANT INSTRUCTIONS
- Do not include headers or format guides.
- Dont include “Option 1”, “Option 2”, “Sample”, or empty choices.
- Write **one clean, realistic question** per item based on the Learning objectives.
- Each question should look like a finished exam question and no placeholders.
- Output must be plain text only and no markdown, no explanations.

---

If type = multiple-choice:
Write one question followed by 4 clear options labeled A–D.
Example:
Choose the letter of the correct answer.
Question: What is the process of cleaning and organizing data called?
A. Data Wrangling
B. Data Mining
C. Data Modeling
D. Data Encryption

If type = true-false:
Write one factual statement that can be answered TRUE or FALSE.
Example:
Question: Exploratory Data Analysis helps visualize trends and patterns in datasets.

If type = identification:
Write one question that defines or describes something the student must name.
Example:
Question: It is the process of analyzing data to discover useful information. __________

If type = enumeration:
Write one question that asks for multiple related items.
Example:
Question: Enumerate four benefits of performing Exploratory Data Analysis (EDA) before applying machine learning algorithms.

If type = essay:
Write one open-ended question that requires analysis or detailed explanation.
Example:
Question: Discuss how Exploratory Data Analysis contributes to improving machine learning model accuracy.

If type = matching:
Write one question with two columns (Column A and Column B) that need to be matched. 
Use clear items in both columns and separate them with commas.
Example:
Question: Match the data types with their correct description.
Column A: Integer, String, Boolean, Float
Column B: True/False values, Whole numbers, Text values, Decimal numbers

If type = problem-solving:
Write one problem scenario that requires calculations, logical reasoning, or stepwise problem-solving. 
Provide all necessary information clearly in the question.
Example:
Question: A company has 2000 customers and wants to analyze sales data to find the average purchase per customer. If total sales are $50,000, calculate the average purchase per customer and explain the steps.

---

Now, generate exactly {num_qs} fully written question(s) in the correct format above.
Do not repeat the same header. Each question should look like a finished exam question and no placeholders.
"""

# =========================================================
# 7. Generate via AI
# =========================================================
raw = ask_model(prompt)

if not raw or len(raw) < 30:
    print(json.dumps({"error": "AI output empty"}))
    sys.exit(1)

# =========================================================
# 8. Robust Parser (CRITICAL FIX)
# =========================================================
def parse_questions(text, q_type, limit):
    import re
    text = re.sub(r"\r\n", "\n", text)
    blocks = re.split(r"\n\s*\n", text)  # split by empty lines

    results = []
    for block in blocks:
        lines = [l.strip() for l in block.splitlines() if l.strip()]
        if not lines:
            continue

        question = lines[0]
        options = None

        if q_type == "multiple-choice":
            options = {}
            for l in lines[1:]:
                m = re.match(r'^([A-D])[\.\)]\s*(.+)', l)
                if m:
                    options[m.group(1)] = m.group(2)
            if len(options) < 2:
                options = None

        elif q_type == "true-false":
            options = {"A": "True", "B": "False"}

        elif q_type == "identification":
            options = None  # student writes the answer

        elif q_type == "enumeration":
            # join all lines as the question, store expected answer as None
            options = None

        elif q_type == "essay":
            options = None

        elif q_type == "matching":
            # Matching expects "Column A: x, y, z" and "Column B: a, b, c"
            col_a = col_b = []
            for line in lines[1:]:
                if line.lower().startswith("column a:"):
                    col_a = [x.strip() for x in line.split(":")[1].split(",") if x.strip()]
                if line.lower().startswith("column b:"):
                    col_b = [x.strip() for x in line.split(":")[1].split(",") if x.strip()]
            if col_a and col_b:
                options = {"ColumnA": col_a, "ColumnB": col_b}

        elif q_type == "problem-solving":
            # keep entire block as the problem text
            options = None

        results.append({
            "question": question,
            "options": options
        })

        if len(results) >= limit:
            break

    return results


questions = parse_questions(raw, q_type, num_qs)

if not questions:
    print(json.dumps({
        "error": "Parsing failed — no questions extracted",
        "preview": raw[:300]
    }))
    sys.exit(1)

# =========================================================
# 9. Insert into Database (GUARANTEED)
# =========================================================
sql = """
INSERT INTO questions
(vault_id, module_id, question_text, question_type, difficulty, options, exam_set, created_at)
VALUES (%s,%s,%s,%s,%s,%s,%s,NOW())
"""

inserted = 0

for q in questions:
    cursor.execute(sql, (
        vault_id,
        module_id,
        f"[SET {exam_set}] {q['question']}" if exam_set != "SINGLE" else q['question'],
        q_type,
        difficulty,
        json.dumps(q["options"]) if q["options"] else None,
        exam_set
    ))
    inserted += 1

conn.commit()

if inserted == 0:
    print(json.dumps({"error": "DB insert failed"}))
    sys.exit(1)

# =========================================================
# 10. Success Output
# =========================================================
print(json.dumps({
    "success": True,
    "inserted": inserted,
    "exam_set": exam_set
}))
