import mysql.connector

def run():
    connection = mysql.connector.connect(
        host='localhost',
        user='root',
        password='Akshay#2001',
        database='haryana_proc'
    )
    cursor = connection.cursor()
    
    # Alter mill table
    try:
        cursor.execute("ALTER TABLE mill ADD COLUMN Revenue_District VARCHAR(255) DEFAULT NULL;")
        connection.commit()
        print("Successfully added Revenue_District to mill table.")
    except Exception as e:
        print("Error/Already exists for mill table:", e)

    # Alter mill1 table if it exists
    cursor.execute("SHOW TABLES LIKE 'mill1'")
    if cursor.fetchone():
        try:
            cursor.execute("ALTER TABLE mill1 ADD COLUMN Revenue_District VARCHAR(255) DEFAULT NULL;")
            connection.commit()
            print("Successfully added Revenue_District to mill1 table.")
        except Exception as e:
            print("Error/Already exists for mill1 table:", e)
    else:
        print("mill1 table does not exist.")

    connection.close()

if __name__ == '__main__':
    run()
