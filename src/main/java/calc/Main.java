package calc;

import java.io.BufferedReader;
import java.io.IOException;
import java.io.InputStreamReader;

public final class Main {
    private Main() {
    }

    public static void main(String[] args) {
        String source;
        if (args.length > 0) {
            source = join(args);
        } else {
            try {
                BufferedReader reader = new BufferedReader(new InputStreamReader(System.in, "UTF-8"));
                source = reader.readLine();
                if (source == null) {
                    source = "";
                }
            } catch (IOException ex) {
                System.out.println("error: " + ex.getMessage());
                System.exit(1);
                return;
            }
        }
        try {
            System.out.println(format(new Parser(source).parse()));
        } catch (CalcException ex) {
            System.out.println("error: " + ex.getMessage());
            System.exit(1);
        }
    }

    static String format(double value) {
        if (Double.isNaN(value) || Double.isInfinite(value)) {
            throw new CalcException("bad number");
        }
        double rounded = Math.rint(value);
        if (value == rounded && Math.abs(value) < 1000000000000000.0) {
            return Long.toString((long) rounded);
        }
        return Double.toString(value);
    }

    private static String join(String[] args) {
        StringBuilder builder = new StringBuilder();
        for (int i = 0; i < args.length; i++) {
            if (i > 0) {
                builder.append(' ');
            }
            builder.append(args[i]);
        }
        return builder.toString();
    }
}
