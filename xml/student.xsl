<?xml version="1.0" encoding="UTF-8"?>

<xsl:stylesheet version="1.0"
  xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

  <xsl:template match="/">
    <html>
      <head>
        <title>Student Records</title>
        <style>
          table { border-collapse: collapse; width: 60%; }
          th, td { border: 1px solid black; padding: 8px; }
          th { background: lightblue; }
        </style>
      </head>

      <body>
        <h2>Student Records (XML → HTML)</h2>

        <table>
          <tr>
            <th>Name</th>
            <th>Roll</th>
            <th>Department</th>
          </tr>

          <xsl:for-each select="students/student">
            <tr>
              <td><xsl:value-of select="name"/></td>
              <td><xsl:value-of select="roll"/></td>
              <td><xsl:value-of select="department"/></td>
            </tr>
          </xsl:for-each>
        </table>

      </body>
    </html>
  </xsl:template>

</xsl:stylesheet>
