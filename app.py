#ESE(Q1)
import pandas as pd

# Function to determine the level based on percentage and given ranges
def determine_level(percentage, upper_range, lower_range):
    if percentage >= upper_range:
        return 3
    elif lower_range <= percentage < upper_range:
        return 2
    else:
        return 1

# Step 1: Read the Excel data into a pandas DataFrame
file_path = 'ESE.xlsx'  # Update the path to your file
df = pd.read_excel(file_path)


# Define the target score based on percentage criteria
target_percentage = int(input("Enter the target percentage: "))
max_marks = int(input("Enter the maximum marks: "))
target_value = (target_percentage / 100) * max_marks
print("Target Value:", target_value)

# Step 2: Calculate the number of students meeting or exceeding target for each question
questions = ['Q1', 'Q2', 'Q3', 'Q4', 'Q5', 'Q6', 'Q7', 'Q8']
co_mapping = {}

for question in questions:
    co_mapping[question] = input(f"Enter the CO for {question}: ")

print("CO Mapping:", co_mapping)

# Calculate boolean columns for each question meeting/exceeding target
for question, co in co_mapping.items():
    df[f'{question}_above_target'] = df[question] >= target_value

# Step 3: Calculate percentages of students meeting/exceeding target for each CO
co_percentages = {}

for co in set(co_mapping.values()):  # Iterate over unique COs
    co_questions = [question for question, c in co_mapping.items() if c == co]
    co_above_target_columns = [f'{q}_above_target' for q in co_questions]
    co_percentages[co] = df[co_above_target_columns].mean().mean() * 100  # Calculate average percentage

# Define the order of COs based on your requirements
co_order = ['CO1', 'CO2', 'CO3', 'CO4', 'CO5', 'CO6']  # Adjust as per your actual CO identifiers

# Print percentages for each CO in the defined order
print("\nPercentages of students meeting/exceeding target for each CO:")
for co in co_order:
    if co in co_percentages:
        percentage = co_percentages[co]
        print(f"{co}: {percentage:.2f}%")
    else:
        print(f"{co}: No data available")  # Handle cases where there is no data for a particular CO

# Example ranges for determining levels
upper_range = 75
lower_range = 50

# Determine levels for each CO based on the percentage
co_levels = {co: determine_level(percentage, upper_range, lower_range) for co, percentage in co_percentages.items()}

# Print levels for each CO
print("\nLevels for each CO based on the percentage:")
sorted_co_levels = sorted(co_levels.items(), key=lambda x: x[0])  # Sort by CO identifier
for co, level in sorted_co_levels:
    print(f"{co}: Level {level}")