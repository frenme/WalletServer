package calc;

import org.junit.Test;

import static org.junit.Assert.assertEquals;
import static org.junit.Assert.fail;

public class ParserTest {
    private static double eval(String text) {
        return new Parser(text).parse();
    }

    @Test
    public void additionAndMultiply() {
        assertEquals(14.0, eval("2 + 3 * 4"), 0.0001);
        assertEquals(20.0, eval("(2 + 3) * 4"), 0.0001);
    }

    @Test
    public void leftToRight() {
        assertEquals(2.0, eval("8 / 2 / 2"), 0.0001);
        assertEquals(-4.0, eval("1 - 2 - 3"), 0.0001);
    }

    @Test
    public void unaryMinus() {
        assertEquals(-3.0, eval("-5 + 2"), 0.0001);
        assertEquals(-6.0, eval("2 * -3"), 0.0001);
        assertEquals(3.0, eval("- (2 + -5)"), 0.0001);
    }

    @Test
    public void nestedBrackets() {
        assertEquals(6.0, eval("((2 + 3) * 2) - 4"), 0.0001);
        assertEquals(5.0, eval("3.5 + 1.5"), 0.0001);
    }

    @Test
    public void missingBracket() {
        try {
            eval("(2 + 3");
            fail("expected bad syntax");
        } catch (CalcException ex) {
            assertEquals("bad syntax", ex.getMessage());
        }
    }

    @Test
    public void badToken() {
        try {
            eval("2 + a");
            fail("expected bad token");
        } catch (CalcException ex) {
            assertEquals("bad token", ex.getMessage());
        }
    }

    @Test
    public void divisionByZero() {
        try {
            eval("1 / 0");
            fail("expected division by zero");
        } catch (CalcException ex) {
            assertEquals("division by zero", ex.getMessage());
        }
    }

    @Test
    public void emptyInput() {
        try {
            eval("  ");
            fail("expected empty expression");
        } catch (CalcException ex) {
            assertEquals("empty expression", ex.getMessage());
        }
    }

    @Test
    public void formatWholeNumber() {
        assertEquals("14", Main.format(new Parser("2+3*4").parse()));
    }
}
