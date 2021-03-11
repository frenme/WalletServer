package calc;

final class Tokenizer {
    private final String input;
    private int index;
    private Token current;

    Tokenizer(String input) {
        this.input = input == null ? "" : input;
        this.index = 0;
        bump();
    }

    Token peek() {
        return current;
    }

    Token next() {
        Token token = current;
        bump();
        return token;
    }

    private void bump() {
        skip();
        if (index >= input.length()) {
            current = new Token(TokenType.END, "");
            return;
        }
        char ch = input.charAt(index);
        if (isDigit(ch)) {
            readNumber();
            return;
        }
        index++;
        current = symbol(ch);
    }

    private void skip() {
        while (index < input.length()) {
            char ch = input.charAt(index);
            if (ch == ' ' || ch == '\t') {
                index++;
            } else {
                return;
            }
        }
    }

    private Token symbol(char ch) {
        if (ch == '+') {
            return new Token(TokenType.PLUS, "+");
        }
        if (ch == '-') {
            return new Token(TokenType.MINUS, "-");
        }
        if (ch == '*') {
            return new Token(TokenType.STAR, "*");
        }
        if (ch == '/') {
            return new Token(TokenType.SLASH, "/");
        }
        if (ch == '(') {
            return new Token(TokenType.LPAREN, "(");
        }
        if (ch == ')') {
            return new Token(TokenType.RPAREN, ")");
        }
        throw new CalcException("bad syntax");
    }

    private void readNumber() {
        int start = index;
        while (index < input.length() && isDigit(input.charAt(index))) {
            index++;
        }
        if (index < input.length() && input.charAt(index) == '.') {
            int mark = index;
            index++;
            int digits = 0;
            while (index < input.length() && isDigit(input.charAt(index))) {
                index++;
                digits++;
            }
            if (digits == 0) {
                index = mark;
            }
        }
        current = new Token(TokenType.NUMBER, input.substring(start, index));
    }

    private static boolean isDigit(char ch) {
        return ch >= '0' && ch <= '9';
    }
}
