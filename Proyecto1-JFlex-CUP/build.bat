@echo off
setlocal EnableExtensions

REM ====== Rutas ======
set "ROOT=%~dp0"
set "SRC=%ROOT%src"
set "TOOLS_PARENT=C:\xampp\htdocs\Compiladores\tools"

REM ====== Encontrar JFlex jar ======
set "JFLEX_JAR="
for %%F in ("%TOOLS_PARENT%\jflex*-full*.jar" "%TOOLS_PARENT%\jflex*.jar") do (
  if exist "%%~fF" set "JFLEX_JAR=%%~fF"
)

REM ====== Encontrar CUP jar ======
set "CUP_JAR="
for %%F in ("%TOOLS_PARENT%\java-cup*.jar" "%TOOLS_PARENT%\cup*.jar") do (
  if exist "%%~fF" set "CUP_JAR=%%~fF"
)

if "%JFLEX_JAR%"=="" (
  echo [ERROR] No se encontro JFlex jar en %TOOLS_PARENT%
  echo Asegurate de tener: jflex-full-1.9.1.jar en esa carpeta
  exit /b 1
)

if "%CUP_JAR%"=="" (
  echo [ERROR] No se encontro CUP jar en %TOOLS_PARENT%
  echo Asegurate de tener: java-cup-11b.jar en esa carpeta
  exit /b 1
)

echo === JFlex: %JFLEX_JAR%
echo === CUP  : %CUP_JAR%
echo.

REM ====== Limpiar generados ======
echo === Limpiando archivos anteriores ===
del /q "%SRC%\Lexer.java" "%SRC%\parser.java" "%SRC%\sym.java" 2>nul
del /q "%SRC%\*.class" 2>nul

REM ====== Generar Lexer ======
echo === Generando Lexer.java (JFlex) ===
pushd "%SRC%"
java -jar "%JFLEX_JAR%" lexer.flex
if errorlevel 1 (
  echo [ERROR] Fallo JFlex.
  popd
  exit /b 1
)

REM ====== Verificar que se genero Lexer.java ======
if not exist "%SRC%\Lexer.java" (
  echo [ERROR] No se genero Lexer.java
  popd
  exit /b 1
)

REM ====== Generar Parser (CUP) ======
echo === Generando parser.java y sym.java (CUP) ===
java -jar "%CUP_JAR%" -parser parser -symbols sym parser.cup
if errorlevel 1 (
  echo [ERROR] Fallo CUP.
  popd
  exit /b 1
)

REM ====== Verificar que se generaron parser.java y sym.java ======
if not exist "%SRC%\parser.java" (
  echo [ERROR] No se genero parser.java
  popd
  exit /b 1
)
if not exist "%SRC%\sym.java" (
  echo [ERROR] No se genero sym.java
  popd
  exit /b 1
)

REM ====== Compilar ======
echo === Compilando (javac) ===
javac -cp ".;%CUP_JAR%" *.java
if errorlevel 1 (
  echo [ERROR] Fallo compilacion javac.
  popd
  exit /b 1
)

echo.
echo ========================================
echo === COMPILACION EXITOSA ===
echo ========================================
echo.
echo Para probar el analizador:
echo 1. Inicia XAMPP (Apache)
echo 2. Abre: http://localhost/Compiladores/Proyecto1-JFlex-CUP/
echo 3. Carga el archivo .txt o .sql
echo ========================================

popd
endlocal