with open('pds_admin_p/PCEdit.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()
for idx in range(164, 183):
    print(f"{idx+1}: {repr(lines[idx])}")
