# Practical 4: Gradient Descent Algorithm to find the local minima of a function
# Function: f(x) = x^2 + 4x + 5 (true minimum is at x = -2)

# --- TASK 1: Define the function and its derivative ---
def f(x):
    return x * x + 4 * x + 5

def derivative(x):
    return 2 * x + 4

# --- TASK 2: Initialize starting point (x), learning rate, and iterations ---
x = float(input("Initial x: "))
learning_rate = float(input("Learning rate (e.g. 0.1): "))
iterations = int(input("Number of iterations: "))

# --- TASK 3: Perform Gradient Descent updates ---
for i in range(iterations):
    x -= learning_rate * derivative(x)
    if i % max(1, iterations // 10) == 0:
        print(f"Iteration {i + 1}: x={x:.6f}, f(x)={f(x):.6f}")

# --- TASK 4: Output the approximate local minimum ---
print(f"Approximate minimum: x={x:.6f}, f(x)={f(x):.6f}")

