import json
import re
import sys

log_file = r'C:\Users\DELL\.gemini\antigravity-ide\brain\325caf44-c8e2-4d4c-b150-f7ccf507e685\.system_generated\logs\transcript.jsonl'

files_content = {}

for line in open(log_file, 'r', encoding='utf-8'):
    try:
        step = json.loads(line)
    except:
        continue

    content = step.get('content', '')
    if not isinstance(content, str):
        continue
    
    # Check if the content has 'File Path: ile:///'
    # Example:
    # File Path: ile:///c:/Users/DELL/OneDrive/Desktop/websitecuatona/sua_nhan_vien.php
    # Total Lines: 333
    # Total Bytes: 18816
    # Showing lines 31 to 67
    
    matches = re.finditer(r'File Path: ile:///([^]+).*?Showing lines (\d+) to (\d+).*?The following code has been modified to include a line number before every line[^\n]*\n(.*)', content, re.DOTALL)
    for m in matches:
        file_path = m.group(1).replace('/', '\\')
        start_line = int(m.group(2))
        end_line = int(m.group(3))
        code_block = m.group(4)
        
        # the code block might have other text after it. We only extract up to the next metadata or end
        # We can extract line by line
        lines = code_block.split('\n')
        extracted_lines = {}
        for l in lines:
            mm = re.match(r'^(\d+): (.*)$', l)
            if mm:
                line_num = int(mm.group(1))
                extracted_lines[line_num] = mm.group(2)
        
        if file_path not in files_content:
            files_content[file_path] = {}
        for num, text in extracted_lines.items():
            files_content[file_path][num] = text

for fp, lines_dict in files_content.items():
    print(f"Extracted {len(lines_dict)} lines for {fp}")
