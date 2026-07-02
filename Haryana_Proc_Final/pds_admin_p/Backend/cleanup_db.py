import mysql.connector

try:
    con = mysql.connector.connect(host="localhost", user="root", password="", database="haryana_proc")
    cursor = con.cursor()
    
    # Get all tables
    cursor.execute("SHOW TABLES")
    all_tables = [t[0].lower() for t in cursor.fetchall()]
    
    # Get all records from optimised_table_leg1
    cursor.execute("SELECT id FROM optimised_table_leg1")
    records = cursor.fetchall()
    
    deleted = 0
    for r in records:
        record_id = r[0]
        expected_table = f"optimiseddata_leg1_{record_id}".lower()
        if expected_table not in all_tables:
            # Delete this orphan record
            cursor.execute("DELETE FROM optimised_table_leg1 WHERE id = %s", (record_id,))
            con.commit()
            print(f"Deleted orphan record: {record_id}")
            deleted += 1
            
    print(f"Cleanup complete. Deleted {deleted} orphan records.")
    
except Exception as e:
    print(f"Error: {e}")
