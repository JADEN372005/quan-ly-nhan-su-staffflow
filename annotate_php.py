# annotate_php.py
import os, sys

def annotate_file(path):
    with open(path, 'r', encoding='utf-8') as f:
        lines = f.readlines()
    annotated = []
    for i, line in enumerate(lines, start=1):
        stripped = line.rstrip('\n')
        # Skip empty lines to keep formatting
        if stripped.strip() == '':
            annotated.append('\n')
            continue
        # Add a comment after the line describing its purpose (placeholder)
        comment = f' // Line {i}: explain purpose'
        annotated.append(stripped + comment + '\n')
    with open(path, 'w', encoding='utf-8') as f:
        f.writelines(annotated)

def main():
    root = os.getcwd()
    for dirpath, _, filenames in os.walk(root):
        for fname in filenames:
            if fname.lower().endswith('.php'):
                full_path = os.path.join(dirpath, fname)
                annotate_file(full_path)
                print(f'Annotated {full_path}')

if __name__ == '__main__':
    main()
