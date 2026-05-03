import java.io.*;
import java.util.*;
import java.io.StringReader;

public class Main {
    
    private static final String DATA_DIR = System.getProperty("user.dir") + File.separator + "data" + File.separator;
    private static Map<String, List<String>> esquemas = new HashMap<>();
    private static Map<String, List<Map<String, String>>> tablas = new HashMap<>();
    
    public static void main(String[] args) {
        if (args.length == 0) {
            System.out.println("Sin entrada");
            return;
        }

        new File(DATA_DIR).mkdirs();

        String input = args[0];
        
        if (input.contains(".txt") || input.contains(".sql")) {
            procesarArchivo(input);
        } else {
            String resultado = procesarConsultaIndividual(input);
            System.out.println(resultado);
        }
    }
    
    private static void procesarArchivo(String archivoPath) {
        try (BufferedReader br = new BufferedReader(new FileReader(archivoPath))) {
            String linea;
            StringBuilder consultaActual = new StringBuilder();
            int numeroConsulta = 0;
            int correctas = 0;
            int errores = 0;
            
            while ((linea = br.readLine()) != null) {
                consultaActual.append(linea).append(" ");
                if (linea.contains(";")) {
                    String consulta = consultaActual.toString().trim();
                    if (!consulta.isEmpty()) {
                        numeroConsulta++;
                        String resultado = procesarConsultaIndividual(consulta);
                        if (!resultado.startsWith("✘")) {
                            correctas++;
                        } else {
                            errores++;
                        }
                        System.out.println(resultado);
                    }
                    consultaActual = new StringBuilder();
                }
            }
            
            System.out.println("\n==================================================");
            System.out.println("RESUMEN FINAL");
            System.out.println("==================================================");
            System.out.println("Total consultas: " + numeroConsulta);
            System.out.println("Correctas: " + correctas);
            System.out.println("Errores: " + errores);
            System.out.println("==================================================");
            
        } catch (IOException e) {
            System.out.println("Error al leer archivo: " + e.getMessage());
        }
    }
    
    private static String procesarConsultaIndividual(String input) {
        String consultaLimpia = input.trim();
        
        if (consultaLimpia.endsWith(";")) {
            consultaLimpia = consultaLimpia.substring(0, consultaLimpia.length() - 1).trim();
        }
        
        if (consultaLimpia.isEmpty()) {
            return "✘ Vacía";
        }
        
        try {
            Lexer lexer = new Lexer(new StringReader(consultaLimpia));
            parser p = new parser(lexer);
            p.parse();

            if (p.hayErrores) {
                return "✘ " + p.errorMensaje;
            } else {
                return ejecutar(consultaLimpia);
            }
            
        } catch (RuntimeException e) {
            String msg = e.getMessage();
            return "✘ " + (msg != null ? msg : "Error léxico/sintáctico");
        } catch (Exception e) {
            return "✘ " + e.getMessage();
        }
    }
    
    private static String ejecutar(String consulta) {
        String lower = consulta.toLowerCase().trim();
        
        if (lower.startsWith("create table")) {
            return ejecutarCreateTable(consulta);
        } else if (lower.startsWith("insert into")) {
            return ejecutarInsert(consulta);
        } else if (lower.startsWith("select")) {
            return ejecutarSelect(consulta);
        } else if (lower.startsWith("update")) {
            return "✓ UPDATE: Sentencia válida";
        } else {
            return "✓ Sentencia válida";
        }
    }
    
    private static String ejecutarCreateTable(String consulta) {
        try {
            String resto = consulta.substring("create table".length()).trim();
            String nombreTabla = resto.split("\\(")[0].trim();
            
            String columnasStr = resto.substring(resto.indexOf("(") + 1, resto.lastIndexOf(")"));
            List<String> columnas = new ArrayList<>();
            
            String[] cols = columnasStr.split(",");
            for (String col : cols) {
                String nombreCol = col.trim().split(" ")[0];
                nombreCol = nombreCol.replace(")", "").replace("(", "").trim();
                if (!nombreCol.isEmpty()) {
                    columnas.add(nombreCol);
                }
            }
            
            esquemas.put(nombreTabla, columnas);
            
            File archivo = new File(DATA_DIR + nombreTabla + ".txt");
            try (PrintWriter writer = new PrintWriter(new FileWriter(archivo))) {
                writer.println(String.join("|", columnas));
            }
            
            return "✓ Tabla '" + nombreTabla + "' creada";
            
        } catch (Exception e) {
            return "✘ Error al crear tabla: " + e.getMessage();
        }
    }
    
    private static String ejecutarInsert(String consulta) {
        try {
            // Extraer nombre de la tabla
            String resto = consulta.substring("insert into".length()).trim();
            String nombreTabla = resto.split("values")[0].trim();
            
            if (nombreTabla.contains("(")) {
                nombreTabla = nombreTabla.substring(0, nombreTabla.indexOf("(")).trim();
            }
            
            // Extraer SOLO los valores, eliminando "values" y paréntesis
            String lowerConsulta = consulta.toLowerCase();
            int posValues = lowerConsulta.indexOf("values");
            if (posValues == -1) {
                return "✘ Formato INSERT incorrecto";
            }
            
            String valoresParte = consulta.substring(posValues + 6).trim();
            // Limpiar paréntesis iniciales y finales
            if (valoresParte.startsWith("(")) {
                valoresParte = valoresParte.substring(1);
            }
            if (valoresParte.endsWith(")")) {
                valoresParte = valoresParte.substring(0, valoresParte.length() - 1);
            }
            
            
            List<String> valores = new ArrayList<>();
            StringBuilder valorActual = new StringBuilder();
            boolean dentroString = false;
            
            for (char c : valoresParte.toCharArray()) {
                if (c == '\'' || c == '"') {
                    dentroString = !dentroString;
                    valorActual.append(c);
                } else if (c == ',' && !dentroString) {
                    String val = valorActual.toString().trim();
                    if (val.startsWith("'") && val.endsWith("'")) {
                        val = val.substring(1, val.length() - 1);
                    }
                    valores.add(val);
                    valorActual = new StringBuilder();
                } else {
                    valorActual.append(c);
                }
            }
            String ultimoValor = valorActual.toString().trim();
            if (ultimoValor.startsWith("'") && ultimoValor.endsWith("'")) {
                ultimoValor = ultimoValor.substring(1, ultimoValor.length() - 1);
            }
            valores.add(ultimoValor);
            
            File archivo = new File(DATA_DIR + nombreTabla + ".txt");
            if (!archivo.exists()) {
                return "✘ Tabla '" + nombreTabla + "' no existe";
            }
            
            // Leer línea de encabezados
            List<String> columnas = null;
            try (BufferedReader reader = new BufferedReader(new FileReader(archivo))) {
                String primeraLinea = reader.readLine();
                if (primeraLinea != null) {
                    columnas = Arrays.asList(primeraLinea.split("\\|"));
                }
            }
            
            if (columnas == null) {
                return "✘ No se pudo leer la estructura de la tabla";
            }
            
            // Escribir en el archivo (append)
            try (PrintWriter writer = new PrintWriter(new FileWriter(archivo, true))) {
                writer.println(String.join("|", valores));
            }
            
            return "✓ Datos insertados en '" + nombreTabla + "'";
            
        } catch (Exception e) {
            return "✘ Error al insertar: " + e.getMessage();
        }
    }
    
    private static String ejecutarSelect(String consulta) {
        String lower = consulta.toLowerCase().trim();
        
        if (lower.contains("conteo(*)")) {
            try {
                String nombreTabla = lower.split("from")[1].trim().split(" ")[0];
                return mostrarConteo(nombreTabla);
            } catch (Exception e) {
                return "Total registros: 0";
            }
        }
        
        if (lower.contains("join") || lower.contains(" a.")) {
            return "✓ Consulta SELECT con JOIN/alias válida";
        }
        
        try {
            String[] partes = lower.split("from");
            if (partes.length < 2) {
                return "✓ Consulta SELECT válida";
            }
            
            String nombreTabla = partes[1].trim().split(" ")[0];
            
            File archivo = new File(DATA_DIR + nombreTabla + ".txt");
            if (!archivo.exists()) {
                return "Tabla '" + nombreTabla + "' no existe";
            }
            
            List<String> columnas = null;
            List<Map<String, String>> datos = new ArrayList<>();
            
            try (BufferedReader reader = new BufferedReader(new FileReader(archivo))) {
                String linea;
                int lineaNum = 0;
                while ((linea = reader.readLine()) != null) {
                    if (lineaNum == 0) {
                        columnas = Arrays.asList(linea.split("\\|"));
                    } else if (lineaNum > 0 && !linea.isEmpty()) {
                        String[] valores = linea.split("\\|");
                        Map<String, String> fila = new LinkedHashMap<>();
                        for (int i = 0; i < columnas.size() && i < valores.length; i++) {
                            fila.put(columnas.get(i), valores[i]);
                        }
                        datos.add(fila);
                    }
                    lineaNum++;
                }
            }
            
            if (datos.isEmpty()) {
                return "<div style='background: #3a3e42; padding: 12px; border-radius: 8px; margin: 10px 0; color: #8a8e93;'>Tabla '" + nombreTabla + "' está vacía (0 registros)</div>";
            }
            
            return mostrarResultadosTabla(columnas, datos);
            
        } catch (Exception e) {
            return "✓ Consulta SELECT válida";
        }
    }
    
    private static String mostrarConteo(String nombreTabla) {
        int total = 0;
        File archivo = new File(DATA_DIR + nombreTabla + ".txt");
        if (archivo.exists()) {
            try (BufferedReader reader = new BufferedReader(new FileReader(archivo))) {
                String linea;
                int lineaNum = 0;
                while ((linea = reader.readLine()) != null) {
                    if (lineaNum > 0) {
                        total++;
                    }
                    lineaNum++;
                }
            } catch (IOException e) {
                return "<div style='background: #3a3e42; padding: 12px; border-radius: 8px; margin: 10px 0; color: #8a8e93;'>Total registros en tabla '" + nombreTabla + "': 0</div>";
            }
        }
        return "<div style='background: #3a3e42; padding: 12px; border-radius: 8px; margin: 10px 0; color: #8a8e93;'>Total registros en tabla '" + nombreTabla + "': " + total + "</div>";
    }
    
    private static String mostrarResultadosTabla(List<String> columnas, List<Map<String, String>> datos) {
        StringBuilder sb = new StringBuilder();
        
        sb.append("<table style='border-collapse: collapse; width: 100%; margin: 10px 0; background: #f5f7f9; border-radius: 8px; overflow: hidden; border: 1px solid #c0c5ca;'>");
        
        sb.append("<thead>");
        sb.append("<tr style='background: #d0d5da;'>");
        for (String col : columnas) {
            sb.append("<th style='padding: 10px 12px; text-align: left; border: 1px solid #c0c5ca; color: #2a2e32; font-weight: 600;'>").append(escapeHtml(col)).append("</th>");
        }
        sb.append("</tr>");
        sb.append("</thead>");
        
        sb.append("<tbody>");
        for (Map<String, String> fila : datos) {
            sb.append("<tr>");
            for (String col : columnas) {
                String valor = fila.get(col);
                if (valor == null) valor = "NULL";
                sb.append("<td style='padding: 8px 12px; border: 1px solid #c0c5ca; color: #2a2e32;'>").append(escapeHtml(valor)).append("</td>");
            }
            sb.append("</tr>");
        }
        sb.append("</tbody>");
        
        sb.append("</table>");
        
        return sb.toString();
    }
    
    private static String escapeHtml(String texto) {
        if (texto == null) return "";
        return texto.replace("&", "&amp;")
                    .replace("<", "&lt;")
                    .replace(">", "&gt;")
                    .replace("\"", "&quot;")
                    .replace("'", "&#39;");
    }
}