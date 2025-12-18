<%@ page session="true" contentType="text/html; charset=UTF-8" %> <%@ taglib
uri="http://www.tonbeller.com/jpivot" prefix="jp" %> <%@ taglib prefix="c"
uri="http://java.sun.com/jstl/core" %>

<!-- MONDRIAN QUERY -->
<jp:mondrianQuery
  id="query01"
  jdbcDriver="com.mysql.cj.jdbc.Driver"
  jdbcUrl="jdbc:mysql://localhost/fpdwo?user=root&password="
  catalogUri="/WEB-INF/queries/fpdwo.xml"
>
SELECT 
  {
    [Measures].[Total Sales],
    [Measures].[Total Orders],
    [Measures].[Total Customers]
  } ON COLUMNS,

  {
    [Time].[Time].DefaultMember
    *
    [Territory].[Territory].DefaultMember
    *
    [Store].[Store].DefaultMember
  } ON ROWS

FROM [SalesCube]


</jp:mondrianQuery>

<c:set var="title01" scope="session"> Analisis Penjualan </c:set>

<jp:table id="table01" query="query01" />
