import java_cup.runtime.Symbol;

%%
%class Lexer
%unicode
%cup
%line
%column
%%

[ \t\r\n]+   { }

/* Símbolos */
"(" { return new Symbol(sym.LPAREN, yyline, yycolumn, yytext()); }
")" { return new Symbol(sym.RPAREN, yyline, yycolumn, yytext()); }
"," { return new Symbol(sym.COMMA, yyline, yycolumn, yytext()); }
";" { return new Symbol(sym.SEMICOLON, yyline, yycolumn, yytext()); }
"*" { return new Symbol(sym.STAR, yyline, yycolumn, yytext()); }
"=" { return new Symbol(sym.EQUALS, yyline, yycolumn, yytext()); }
"." { return new Symbol(sym.DOT, yyline, yycolumn, yytext()); }

/* Números */
[0-9]+"."[0-9]+ {
    return new Symbol(sym.DECIMAL_NUM, yyline, yycolumn, Double.parseDouble(yytext()));
}
[0-9]+ {
    return new Symbol(sym.NUM, yyline, yycolumn, Integer.parseInt(yytext()));
}

/* Strings */
\'([^\'\\]|\\.)*\' {
    String texto = yytext().substring(1, yytext().length() - 1);
    return new Symbol(sym.STRING, yyline, yycolumn, texto);
}
\"([^\"\\]|\\.)*\" {
    String texto = yytext().substring(1, yytext().length() - 1);
    return new Symbol(sym.STRING, yyline, yycolumn, texto);
}

/* Palabras reservadas */
[a-zA-Z_][a-zA-Z0-9_]* {
    String palabra = yytext().toLowerCase();

    switch (palabra) {
        case "create":     return new Symbol(sym.CREATE, yyline, yycolumn, yytext());
        case "table":      return new Symbol(sym.TABLE, yyline, yycolumn, yytext());
        case "select":     return new Symbol(sym.SELECT, yyline, yycolumn, yytext());
        case "from":       return new Symbol(sym.FROM, yyline, yycolumn, yytext());
        case "where":      return new Symbol(sym.WHERE, yyline, yycolumn, yytext());
        case "update":     return new Symbol(sym.UPDATE, yyline, yycolumn, yytext());
        case "set":        return new Symbol(sym.SET, yyline, yycolumn, yytext());
        case "insert":     return new Symbol(sym.INSERT, yyline, yycolumn, yytext());
        case "into":       return new Symbol(sym.INTO, yyline, yycolumn, yytext());
        case "values":     return new Symbol(sym.VALUES, yyline, yycolumn, yytext());
        case "conteo":     return new Symbol(sym.CONTEO, yyline, yycolumn, yytext());

        case "as":         return new Symbol(sym.AS, yyline, yycolumn, yytext());
        case "sum":        return new Symbol(sym.SUM, yyline, yycolumn, yytext());
        case "inner":      return new Symbol(sym.INNER, yyline, yycolumn, yytext());
        case "join":       return new Symbol(sym.JOIN, yyline, yycolumn, yytext());
        case "on":         return new Symbol(sym.ON, yyline, yycolumn, yytext());
        case "group":      return new Symbol(sym.GROUP, yyline, yycolumn, yytext());
        case "by":         return new Symbol(sym.BY, yyline, yycolumn, yytext());
        case "order":      return new Symbol(sym.ORDER, yyline, yycolumn, yytext());
        case "desc":       return new Symbol(sym.DESC, yyline, yycolumn, yytext());
        case "asc":        return new Symbol(sym.ASC, yyline, yycolumn, yytext());
        case "limit":      return new Symbol(sym.LIMIT, yyline, yycolumn, yytext());

        case "int":        return new Symbol(sym.INT_TYPE, yyline, yycolumn, yytext());
        case "varchar":    return new Symbol(sym.VARCHAR_TYPE, yyline, yycolumn, yytext());
        case "decimal":    return new Symbol(sym.DECIMAL_TYPE, yyline, yycolumn, yytext());
        case "datetime":   return new Symbol(sym.DATETIME_TYPE, yyline, yycolumn, yytext());
        case "primary":    return new Symbol(sym.PRIMARY, yyline, yycolumn, yytext());
        case "key":        return new Symbol(sym.KEY, yyline, yycolumn, yytext());
        case "foreign":    return new Symbol(sym.FOREIGN, yyline, yycolumn, yytext());
        case "references": return new Symbol(sym.REFERENCES, yyline, yycolumn, yytext());

        default:
            return new Symbol(sym.ID, yyline, yycolumn, yytext());
    }
}

/* Errores léxicos */
"@" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '@'"); }
"#" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '#'"); }
"$" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '$'"); }
"%" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '%'"); }
"&" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '&'"); }
"?" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '?'"); }
"¡" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '¡'"); }
"¿" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '¿'"); }
"¬" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '¬'"); }
"€" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '€'"); }
"¨" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '¨'"); }
"¥" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '¥'"); }
"§" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '§'"); }
"~" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '~'"); }
"\\" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '\\'"); }
"|" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '|'"); }
"°" { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '°'"); }
. { throw new RuntimeException("Error léxico en línea " + (yyline + 1) + ", columna " + (yycolumn + 1) + ": '" + yytext() + "'"); }