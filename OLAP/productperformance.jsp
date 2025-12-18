<%@ page session="true" contentType="text/html; charset=UTF-8" %>
<%@ taglib uri="http://www.tonbeller.com/jpivot" prefix="jp" %>
<%@ taglib prefix="c" uri="http://java.sun.com/jstl/core" %>

<jp:mondrianQuery
  id="query01"
  jdbcDriver="com.mysql.cj.jdbc.Driver"
  jdbcUrl="jdbc:mysql://localhost/fpdwo?user=root&password="
  catalogUri="/WEB-INF/queries/fpdwo.xml"
>

SELECT
{
    [Measures].[Total Products],
    [Measures].[Total Quantity],
    [Measures].[Total Orders],
    [Measures].[Total Sales],
    [Measures].[Average Sales per Product],
    [Measures].[Average Orders per Product]
} ON COLUMNS,

[Product].[All Products] ON ROWS

FROM [SalesCube]

</jp:mondrianQuery>

<c:set var="title01" scope="session">Product Performance Analysis</c:set>

<jp:table id="tableProduct" query="query01" />
