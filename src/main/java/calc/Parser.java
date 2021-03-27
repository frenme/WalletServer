package calc;

final class Parser {
    private final Tokenizer tokenizer;

    Parser(String input) {
        if (input == null || input.trim().isEmpty()) {
            throw new CalcException("empty expression");
        }
        this.tokenizer = new Tokenizer(input);
    }

    double parse() {
        double value = expression();
        if (tokenizer.peek().type != TokenType.END) {
            throw new CalcException("bad syntax");
        }
        return value;
    }

    private double expression() {
        double value = term();
        while (tokenizer.peek().type == TokenType.PLUS || tokenizer.peek().type == TokenType.MINUS) {
            TokenType op = tokenizer.next().type;
            double right = term();
            if (op == TokenType.PLUS) {
                value = value + right;
            } else {
                value = value - right;
            }
        }
        return value;
    }

    private double term() {
        double value = unary();
        while (tokenizer.peek().type == TokenType.STAR || tokenizer.peek().type == TokenType.SLASH) {
            TokenType op = tokenizer.next().type;
            double right = unary();
            if (op == TokenType.STAR) {
                value = value * right;
            } else {
                if (right == 0.0) {
                    throw new CalcException("division by zero");
                }
                value = value / right;
            }
        }
        return value;
    }

    private double unary() {
        if (tokenizer.peek().type == TokenType.MINUS) {
            tokenizer.next();
            return -unary();
        }
        return primary();
    }

    private double primary() {
        Token token = tokenizer.peek();
        if (token.type == TokenType.NUMBER) {
            tokenizer.next();
            return Double.parseDouble(token.text);
        }
        if (token.type == TokenType.LPAREN) {
            tokenizer.next();
            double value = expression();
            if (tokenizer.peek().type != TokenType.RPAREN) {
                throw new CalcException("bad syntax");
            }
            tokenizer.next();
            return value;
        }
        throw new CalcException("bad syntax");
    }
}
