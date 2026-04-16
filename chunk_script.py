import re
import os

# file sumber
source_file = "Http/Controllers/C_dosen.php"

# folder output
output_dir = "Http/Controllers/chunks_c_dosen"

# jumlah function per file
functions_per_chunk = 15

os.makedirs(output_dir, exist_ok=True)

with open(source_file, "r", encoding="utf-8") as f:
    content = f.read()

# cari semua function
pattern = r"(if\s*\(!function_exists\([^\)]*\)\)\s*\{.*?\})"
functions = re.findall(pattern, content, re.DOTALL)

print("Total function ditemukan:", len(functions))

chunks = [
    functions[i:i + functions_per_chunk]
    for i in range(0, len(functions), functions_per_chunk)
]

for idx, chunk in enumerate(chunks, start=1):

    file_name = f"get_field_helper_part{idx}.php"
    path = os.path.join(output_dir, file_name)

    with open(path, "w", encoding="utf-8") as f:
        f.write("<?php\n\n")
        f.write("\n\n".join(chunk))

    print("Created:", file_name)

print("Selesai chunking.")