Expression calculator

Java program that reads one arithmetic expression and prints the result.

It understands numbers, plus, minus, multiply, divide, and brackets. Multiply and divide happen before plus and minus. Operations of the same kind go from left to right.

mvn -q package
java -jar target/calculator-1.0.jar "2 + 3 * (4 - 1)"

With no arguments it reads one line from the keyboard. A bad expression or division by zero prints error: and no number.
